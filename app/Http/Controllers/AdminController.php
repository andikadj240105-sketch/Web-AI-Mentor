<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash; // <--- TAMBAHKAN INI DI PALING ATAS
use Illuminate\Validation\Rule;
use App\Models\Mentor; // <--- Jangan lupa import ini
use Carbon\Carbon;

class AdminController extends Controller

{
    // 1. DASHBOARD UTAMA ADMIN
    // 1. DASHBOARD UTAMA ADMIN
    public function index()
    {
        // A. Statistik Utama
        $totalUsers = User::where('role', 'user')->count();
        $totalMentors = Mentor::count();
        $totalSessions = \App\Models\ChatSession::count();
        
        // User yang aktif dalam 24 jam terakhir (Simulasi Active Now)
        $activeUsers = \App\Models\ChatMessage::where('created_at', '>=', now()->subDay())
            ->distinct('sender') // Jika ada kolom sender user_id
            ->count();
        if ($activeUsers == 0) $activeUsers = 1; // Minimal admin sendiri


        // B. Recent Activity (User Baru Mendaftar)
        $recentUsers = User::orderBy('created_at', 'desc')->take(3)->get();


        // C. Top Mentors (Sama seperti di Analytics)
        $topMentors = Mentor::withCount('chatSessions')
            ->orderBy('chat_sessions_count', 'desc')
            ->take(3)
            ->get();


        return view('admin_dashboard', compact(
            'totalUsers', 
            'totalMentors', 
            'totalSessions', 
            'activeUsers',
            'recentUsers',
            'topMentors'
        ));
    }

    // 2. HALAMAN MANAJEMEN USER
    public function users()
    {
        // Ambil semua user, urutkan dari yang terbaru
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        
        return view('admin_users', compact('users'));
    }

    // 3. FITUR HAPUS USER
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        // Cegah Admin menghapus dirinya sendiri
        if ($user->id == auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }

   public function storeUser(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:user,educator,admin', // Validasi Role wajib dipilih
        ]);

        // 2. Simpan ke Database
        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            
            // --- BAGIAN INI YANG KEMUNGKINAN HILANG SEBELUMNYA ---
            'role' => $request->role, 
            // -----------------------------------------------------
        ]);

        return back()->with('success', 'User baru berhasil ditambahkan.');
    }

    public function mentors()
    {
        // Ambil data mentor beserta relasi user (educator) dan hitung jumlah sesi chat
        $mentors = Mentor::with('user')
            ->withCount('chatSessions') // Menghitung jumlah sesi chat otomatis
            ->orderBy('created_at', 'desc')
            ->get();

        // Ambil daftar user yang role-nya 'educator' untuk Dropdown di Modal Tambah
        $educators = User::where('role', 'educator')->get();

        return view('admin_mentors', compact('mentors', 'educators'));
    }

    // 6. SIMPAN MENTOR BARU
    public function storeMentor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:mentors,slug',
            'bio' => 'required|string',
            'category' => 'required|string',
            'user_id' => 'required|exists:users,id', // Harus pilih educator
        ]);

        Mentor::create([
            'educator_id' => $request->user_id, // Educator yang bertanggung jawab
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->slug),
            'bio' => $request->bio,
            'category' => $request->category,
            'image' => 'https://ui-avatars.com/api/?name=' . urlencode($request->name) . '&background=random', // Default Image
        ]);

        return back()->with('success', 'Mentor baru berhasil dibuat.');
    }

    // 7. HAPUS MENTOR
    public function deleteMentor($id)
    {
        Mentor::findOrFail($id)->delete();
        return back()->with('success', 'Mentor berhasil dihapus.');
    }

    // 8. HALAMAN ANALYTICS & REPORTS (FINAL)
    public function analytics()
    {
        // A. METRIK UTAMA (KARTU ATAS)
        $totalUsers = User::where('role', 'user')->count();
        $totalSessions = \App\Models\ChatSession::count();
        $totalMessages = \App\Models\ChatMessage::count();
        
        // Hitung rata-rata pesan per sesi (Engagement)
        $avgMessagesPerSession = $totalSessions > 0 ? round($totalMessages / $totalSessions, 1) : 0;


        // B. GRAFIK BATANG MINGGUAN (Weekly Sessions)
        // Kita ambil data 7 hari terakhir
        $weeklyStats = [];
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        
        // Loop 7 hari ke belakang dari hari ini
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = \App\Models\ChatSession::whereDate('created_at', $date)->count();
            
            $weeklyStats[] = [
                'day' => $date->format('D'), // Mon, Tue, etc
                'count' => $count,
                'percentage' => ($count > 0) ? min(($count / 50) * 100, 100) : 0 // Asumsi max 50 sesi/hari agar grafik enak dilihat
            ];
        }


        // C. TOP MENTOR PERFORMANCE (SIDEBAR KANAN)
        // Ambil 5 Mentor dengan sesi terbanyak
        $topMentors = Mentor::withCount('chatSessions')
            ->orderBy('chat_sessions_count', 'desc')
            ->take(5)
            ->get();


        // D. USER ENGAGEMENT (METRIK BAWAH)
        $newUsersThisMonth = User::where('role', 'user')
            ->whereMonth('created_at', Carbon::now()->month)
            ->count();

        return view('admin_analytics', compact(
            'totalUsers', 
            'totalSessions', 
            'avgMessagesPerSession',
            'weeklyStats',
            'topMentors',
            'newUsersThisMonth'
        ));
    }
    // 9. HALAMAN TRAINING (Placeholder)
    public function training()
    {
        return view('admin_training');
    }
}