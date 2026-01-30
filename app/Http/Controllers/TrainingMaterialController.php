<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrainingMaterial;
use App\Models\Mentor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TrainingMaterialController extends Controller
{
    // 1. Tampilkan Halaman List Materi (My Materials)
    public function index()
    {
        // Ambil mentor milik educator yang sedang login
        $mentor = Mentor::where('educator_id', Auth::id())->first();

        // Jika belum punya mentor (antisipasi error), kosongkan list
        $materials = $mentor ? $mentor->materials()->latest()->get() : [];

        return view('educator_materials', compact('materials'));
    }

    // 2. Tampilkan Halaman Form Upload (AI Training)
    public function create()
    {
        return view('educator_training');
    }

    // 3. Proses Simpan File (Upload Logic)
    public function store(Request $request)
    {
        // A. Validasi
        $request->validate([
            'file' => 'required|mimes:pdf|max:10240', // Max 10MB, Wajib PDF
        ]);

        // B. Cari Mentor Milik Educator Ini
        $mentor = Mentor::where('educator_id', Auth::id())->first();
        
        if (!$mentor) {
            return back()->withErrors(['msg' => 'Anda belum memiliki profil AI Mentor.']);
        }

        // C. Proses Upload ke Storage Laravel
        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName(); // Beri timestamp agar unik
        
        // Simpan ke folder "public/training_files"
        $path = $file->storeAs('training_files', $filename, 'public');

        // D. Simpan Data ke Database
        TrainingMaterial::create([
            'mentor_id' => $mentor->id,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $this->formatSize($file->getSize()),
            'status' => 'active' // Kita set langsung active untuk MVP
        ]);

        // E. Kembali dengan pesan sukses
        return redirect('/educator/materials')->with('success', 'Materi berhasil diupload!');
    }

    // Helper: Ubah bytes jadi KB/MB
    private function formatSize($bytes)
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' bytes';
    }
}