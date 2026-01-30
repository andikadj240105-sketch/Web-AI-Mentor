<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AudioController extends Controller
{
    public function generate(Request $request)
    {
        // 1. VALIDASI: Pastikan ada pesan yang dikirim
        $request->validate([
            'message' => 'required|string',
        ]);

        $textToSpeak = $request->message;
        
        // Log untuk cek di server
        Log::info("Request ElevenLabs: " . substr($textToSpeak, 0, 50));

        try {
            // 2. AMBIL KUNCI DARI .ENV
            $apiKey = env('ELEVENLABS_API_KEY');
            $voiceId = env('ELEVENLABS_VOICE_ID', 'pNInz6obpgDQGcFmaJgB'); // Default Voice ID

            // Cek jika API Key lupa diisi
            if (!$apiKey) {
                return response()->json(['error' => 'API Key ElevenLabs belum diisi di file .env'], 500);
            }

            // 3. KIRIM KE ELEVENLABS
            $response = Http::withHeaders([
                'xi-api-key' => $apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'audio/mpeg'
            ])->post("https://api.elevenlabs.io/v1/text-to-speech/{$voiceId}", [
                'text' => $textToSpeak,
                'model_id' => 'eleven_multilingual_v2', // Model V2 bagus untuk Bahasa Indonesia
                'voice_settings' => [
                    'stability' => 0.5,       // 0.5 = Seimbang (Ekspresif tapi stabil)
                    'similarity_boost' => 0.75
                ]
            ]);

            // 4. CEK HASIL
            if ($response->successful()) {
                // Sukses! Kirim file MP3 langsung ke browser
                return response($response->body(), 200)
                    ->header('Content-Type', 'audio/mpeg');
            }

            // 5. JIKA GAGAL (Biasanya karena kuota habis atau API Key salah)
            $errorMsg = $response->json();
            Log::error("ElevenLabs Gagal: " . json_encode($errorMsg));

            return response()->json([
                'error' => 'Gagal generate audio ElevenLabs.',
                'detail' => $errorMsg
            ], $response->status());

        } catch (\Exception $e) {
            Log::error("Server Error: " . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan server'], 500);
        }
    }
}