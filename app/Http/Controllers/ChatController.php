<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatSession;
use App\Models\ChatMessage;
use App\Models\Mentor;
use App\Models\TrainingMaterial; // Pastikan model ini ada
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Smalot\PdfParser\Parser; // Pastikan library ini terinstall

class ChatController extends Controller
{
    // Menampilkan Halaman Chat
    public function show($mentorSlug)
{
    $mentor = Mentor::where('slug', $mentorSlug)->firstOrFail();
    
    // LOGIKA BARU: Cek apakah file gambar benar-benar ada di folder
    $imagePath = 'storage/' . $mentor->image;
    if (!$mentor->image || !file_exists(public_path($imagePath))) {
        // Jika file tidak ada, pakai UI Avatars (Inisial Nama)
        $mentorImageSrc = 'https://ui-avatars.com/api/?name=' . urlencode($mentor->name) . '&background=random&size=512';
    } else {
        $mentorImageSrc = asset($imagePath);
    }
    
    $session = ChatSession::firstOrCreate([
        'user_id' => Auth::id(),
        'mentor_id' => $mentor->id
    ]);
    
    $messages = $session->messages()->orderBy('created_at', 'asc')->get();
    
    // Kirim variabel baru $mentorImageSrc ke view
    return view('mentor_chat', compact('mentor', 'session', 'messages', 'mentorImageSrc'));
}
    // Memproses Pesan (Chat + Suara + Video)
    public function sendMessage(Request $request, $mentorSlug)
    {
        // 1. SETTING TIMEOUT PHP (PENTING AGAR TIDAK PUTUS DI TENGAH JALAN)
        set_time_limit(300); // 5 Menit
        ini_set('max_execution_time', 300);

        $request->validate(['message' => 'required']);
        $mentor = Mentor::where('slug', $mentorSlug)->firstOrFail();
        
        // Setup Session
        $session = ChatSession::firstOrCreate([
            'user_id' => Auth::id(),
            'mentor_id' => $mentor->id
        ]);

        // Simpan Pesan User
        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender' => 'user',
            'message' => $request->message
        ]);

        // --- STEP 1: RAG / KONTEKS DARI PDF ---
        $contextMateri = "";
        try {
            if (class_exists('App\Models\TrainingMaterial')) {
                $materials = TrainingMaterial::where('mentor_id', $mentor->id)->get();
                $parser = new Parser();
                foreach($materials as $material) {
                    $filePath = storage_path('app/public/' . $material->file_path);
                    if (file_exists($filePath)) {
                        try {
                            $pdf = $parser->parseFile($filePath);
                            $text = preg_replace('/[^\x20-\x7E\n]/', ' ', $pdf->getText());
                            $contextMateri .= substr($text, 0, 10000); // Batas karakter
                        } catch (\Exception $err) { continue; }
                    }
                }
            }
        } catch (\Exception $e) { Log::warning("PDF Error: " . $e->getMessage()); }

        // --- STEP 2: REQUEST KE AI (GROQ) ---
        $groqApiKey = env('GROQ_API_KEY'); 
        $aiReply = "Maaf, saya sedang tidak bisa menjawab saat ini.";

        $systemContent = "Kamu adalah " . $mentor->name . ". " . $mentor->bio;
        if (!empty($contextMateri)) {
            $systemContent .= "\n\nINFORMASI PENTING:\n" . $contextMateri;
            $systemContent .= "\n\nINSTRUKSI: Jawablah pertanyaan user berdasarkan informasi di atas.";
        }
        
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $groqApiKey,
                'Content-Type' => 'application/json'
            ])->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.3-70b-versatile', 
                'messages' => [
                    ['role' => 'system', 'content' => $systemContent],
                    ['role' => 'user', 'content' => $request->message]
                ],
                'temperature' => 0.7,
                'max_tokens' => 800
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $rawText = $data['choices'][0]['message']['content'] ?? '';
                $aiReply = str_replace(['#', '*', 'Wait', 'wait'], '', $rawText); 
            }
        } catch (\Exception $e) {
            Log::error("Groq AI Error: " . $e->getMessage());
            $aiReply = "Maaf, koneksi otak saya sedang bermasalah.";
        }

        // --- STEP 3: GENERATE AUDIO (ELEVENLABS) ---
        $audioFileName = $this->generateElevenLabsAudio($aiReply, $mentor);

        // --- STEP 4: GENERATE VIDEO (GOOGLE COLAB) ---
        // Kita buat variabel penampung videoUrl = null secara default
        $videoUrl = null;
        
        // Hanya jalankan jika fitur diaktifkan DAN audio berhasil dibuat
        if (env('ENABLE_VIDEO_AVATAR', false) && $audioFileName) {
            $fotoProfil = $mentor->image ?? 'default_avatar.jpg';
            
            // WRAP DALAM TRY-CATCH SUPAYA ERROR VIDEO TIDAK MEMATIKAN CHAT
            try {
                $videoUrl = $this->generateVideoAvatar($audioFileName, $fotoProfil);
            } catch (\Exception $e) {
                Log::error("Video Generation GAGAL/TIMEOUT: " . $e->getMessage());
                // Tidak perlu throw error, biarkan $videoUrl null, frontend akan fallback ke audio
            }
        }

        // Simpan Pesan AI
        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender' => 'ai',
            'message' => $aiReply
        ]);

        return response()->json([
            'status' => 'success',
            'ai_message' => $aiReply, 
            'audio_url' => $audioFileName ? asset('storage/audio/' . $audioFileName) : null,
            'video_url' => $videoUrl, // Bisa null jika timeout/error
            'time' => now()->format('H:i')
        ]);
    }

    // Fungsi Audio
    private function generateElevenLabsAudio($text, $mentor)
    {
        $apiKey = env('ELEVENLABS_API_KEY'); 
        $voiceId = $mentor->voice_id ?? '21m00Tcm4TlvDq8ikWAM'; // Voice Default

        if (!$apiKey) return null;

        try {
            $response = Http::withHeaders([
                'xi-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])->post("https://api.elevenlabs.io/v1/text-to-speech/$voiceId", [
                'text' => substr($text, 0, 400), // Hemat kuota, ambil 400 karakter awal
                'model_id' => 'eleven_multilingual_v2',
            ]);

            if ($response->successful()) {
                $fileName = 'reply_' . uniqid() . '.mp3';
                Storage::disk('public')->put('audio/' . $fileName, $response->body());
                return $fileName;
            }
        } catch (\Exception $e) {
            Log::error("ElevenLabs Error: " . $e->getMessage());
        }
        return null;
    }

    // Fungsi Video (DENGAN TIMEOUT TINGGI)
    private function generateVideoAvatar($audioFileName, $dbImagePath)
    {
        $colabBaseUrl = rtrim(env('COLAB_VIDEO_URL'), '/');
        if (!$colabBaseUrl) return null;

        // Siapkan Path
        $audioPath = storage_path('app/public/audio/' . $audioFileName);
        $relativePath = str_replace(['/storage/', 'storage/'], '', $dbImagePath);
        $photoPath = storage_path('app/public/' . $relativePath);
        if (!file_exists($photoPath)) $photoPath = public_path('images/default_avatar.jpg');

        try {
            // REQUEST KE COLAB DENGAN TIMEOUT 300 DETIK (5 MENIT)
            $response = Http::timeout(300) 
                ->connectTimeout(30)
                ->attach('image', file_get_contents($photoPath), basename($photoPath))
                ->attach('audio', file_get_contents($audioPath), basename($audioPath))
                ->post($colabBaseUrl . '/lipsync');

            if ($response->successful()) {
                $videoName = 'video_' . uniqid() . '.mp4';
                Storage::disk('public')->put('videos/' . $videoName, $response->body());
                return asset('storage/videos/' . $videoName);
            }
        } catch (\Exception $e) {
            // Tangkap error timeout spesifik HTTP Client
            Log::error("HTTP Client Error ke Colab: " . $e->getMessage());
            throw $e; // Lempar ke atas agar ditangkap blok try-catch utama
        }
        return null;
    }
}