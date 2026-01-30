<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Mentor;
use App\Models\TrainingMaterial;

class EducatorController extends Controller
{
    // =========================================================================
    // 1. DASHBOARD UTAMA EDUCATOR
    // =========================================================================
    public function index()
    {
        // 1. AMBIL DATA USER YANG SEDANG LOGIN
        $user = Auth::user(); 
        
        // 2. AMBIL MENTOR MILIK EDUCATOR INI
        // Kita cari mentor dimana 'educator_id' adalah ID user yang login
        $mentor = Mentor::where('educator_id', $user->id)
            ->withCount('chatSessions') // Hitung jumlah sesi chat
            ->first();

        // 3. LOGIKA STATISTIK
        if ($mentor) {
            // A. TRAINING MATERIALS
            // Karena materi terikat pada Mentor (bukan user langsung), kita cari pakai 'mentor_id'
            $totalMaterials = TrainingMaterial::where('mentor_id', $mentor->id)->count();
            
            // B. TOTAL SESSION
            $totalSessions = $mentor->chat_sessions_count;
            
            // C. RATING (Dinamis dari tabel reviews)
            // Jika ada review, hitung rata-rata. Jika tidak, set 0.
            $avgRating = $mentor->reviews()->exists() 
                ? number_format($mentor->reviews()->avg('rating'), 1) 
                : 0;

            // D. AI ACCURACY (Simulasi sederhana)
            $aiAccuracy = $totalMaterials > 0 ? 95 : 0; 

            // E. RECENT UPLOADS
            // Ambil 3 materi terakhir berdasarkan 'mentor_id'
            $recentUploads = TrainingMaterial::where('mentor_id', $mentor->id)
                ->orderBy('created_at', 'desc')
                ->take(3)
                ->get();
        } else {
            // Jika Educator belum punya mentor (belum di-assign Admin)
            $totalMaterials = 0;
            $totalSessions  = 0;
            $avgRating      = 0;
            $aiAccuracy     = 0;
            $recentUploads  = collect(); // Koleksi kosong agar tidak error di loop
        }

        // 4. KIRIM SEMUA VARIABEL KE VIEW
        return view('educator_dashboard', compact(
            'user',
            'mentor',
            'totalMaterials',
            'totalSessions',
            'avgRating',
            'aiAccuracy',
            'recentUploads'
        ));
    }

    // =========================================================================
    // 2. HALAMAN PROFIL PRIBADI
    // =========================================================================
    public function profile()
    {
        $user = Auth::user();
        return view('educator_profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'nullable|string',
            'location' => 'nullable|string',
            'title' => 'nullable|string',
            'years_experience' => 'nullable|integer',
            'bio' => 'nullable|string',
            'specialization' => 'nullable|string',
        ]);

        $user->update($request->except(['password'])); 

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password lama salah.');
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }

    // =========================================================================
    // 3. HALAMAN MY AI MENTOR
    // =========================================================================
    public function myMentor()
    {
        $user = Auth::user();
        
        // Cari mentor milik educator ini
        $mentor = Mentor::where('educator_id', $user->id)
            ->withCount('chatSessions')
            ->first();

        return view('educator_my_mentor', compact('mentor'));
    }

    public function updateMentor(Request $request, $id)
    {
        // Pastikan hanya bisa edit mentor milik sendiri
        $mentor = Mentor::where('educator_id', Auth::id())->findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'category' => 'required|string',
            'bio'      => 'required|string',
            'voice_id' => 'nullable|string', // Untuk ElevenLabs (Opsional)
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name'     => $request->name,
            'category' => $request->category,
            'bio'      => $request->bio,
            'voice_id' => $request->voice_id,
        ];

        // Logika Upload Gambar
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika bukan default
            if ($mentor->image && !str_contains($mentor->image, 'ui-avatars.com') && !str_contains($mentor->image, 'unsplash.com')) {
                $oldPath = str_replace('/storage/', '', $mentor->image);
                Storage::disk('public')->delete($oldPath);
            }

            // Simpan gambar baru
            $path = $request->file('image')->store('mentors', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $mentor->update($data);

        return back()->with('success', 'Profil AI Mentor berhasil diperbarui.');
    }
}