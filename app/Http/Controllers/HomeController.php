<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mentor; // Pastikan model Mentor di-import

class HomeController extends Controller
{
    /**
     * Menampilkan dashboard user berisi daftar mentor.
     */
    public function index()
    {
        // 1. Ambil data mentor yang statusnya 'active' (true)
        // 2. latest() -> Agar mentor yang baru dibuat muncul paling depan
        // 3. get() -> Eksekusi query
        $mentors = Mentor::where('is_active', true)
                         ->latest() 
                         ->get();

        // Kirim data $mentors ke view 'user_dashboard.blade.php'
        return view('mentors', compact('mentors'));
    }
}