<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TrainingMaterialController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EducatorController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AudioController; // <--- PASTIKAN INI ADA

/*
|--------------------------------------------------------------------------
| 1. HALAMAN PUBLIK & LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/home');
    }
    return view('welcome');
})->name('welcome');


/*
|--------------------------------------------------------------------------
| 2. AUTHENTICATION (LOGIN & LOGOUT)
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('user_login');
})->name('login.user');

Route::get('/login-portal', function () {
    return view('login_portal');
})->name('login');

Route::post('/login-portal', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| 3. ROUTES KHUSUS USER (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // DASHBOARD UTAMA USER
    Route::get('/mentors', [HomeController::class, 'index'])->name('mentors');

    // SMART REDIRECT
    Route::get('/home', function () {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard'); 
        } elseif ($user->role === 'educator') {
            return redirect()->route('educator.dashboard'); 
        } else {
            return redirect()->route('mentors'); 
        }
    })->name('home');

    // Chatting Room
    Route::post('/chat/audio', [App\Http\Controllers\AudioController::class, 'generate'])->name('chat.audio');

    // --- BARU SETELAHNYA ROUTE CHAT DENGAN {WILDCARD} ---
    Route::get('/chat/{mentorSlug}', [App\Http\Controllers\ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{mentorSlug}', [App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');
    
    // Fitur Tambahan (Review & Audio)
    Route::post('/review', [ReviewController::class, 'store'])->name('review.store');
    
    // INI ROUTE PENTING UNTUK SUARA:
});

/*
|--------------------------------------------------------------------------
| 4. ROUTES KHUSUS EDUCATOR
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('educator')->group(function () {
    Route::get('/', [EducatorController::class, 'index'])->name('educator.dashboard');
    
    Route::get('/training', [TrainingMaterialController::class, 'create'])->name('training.create');
    Route::post('/training', [TrainingMaterialController::class, 'store'])->name('training.store');
    Route::get('/materials', [TrainingMaterialController::class, 'index'])->name('materials.index');
    
    Route::get('/my-mentor', [EducatorController::class, 'myMentor'])->name('educator.my_mentor');
    Route::put('/my-mentor/{id}', [EducatorController::class, 'updateMentor'])->name('educator.my_mentor.update');
    
    Route::get('/profile', [EducatorController::class, 'profile'])->name('educator.profile');
    Route::put('/profile', [EducatorController::class, 'updateProfile'])->name('educator.profile.update');
    Route::put('/profile/password', [EducatorController::class, 'updatePassword'])->name('educator.password.update');
});


/*
|--------------------------------------------------------------------------
| 5. ROUTES KHUSUS ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');

    Route::get('/mentors', [AdminController::class, 'mentors'])->name('admin.mentors');
    Route::post('/mentors', [AdminController::class, 'storeMentor'])->name('admin.mentors.store');
    Route::delete('/mentors/{id}', [AdminController::class, 'deleteMentor'])->name('admin.mentors.delete');

    Route::get('/training', [AdminController::class, 'training'])->name('admin.training');
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
    Route::get('/settings', function () { return view('admin_settings'); })->name('admin.settings');
});

// Route Cek Model (Opsional)
Route::get('/cek-model', function () {
    $apiKey = 'AIzaSyDxFuctnEKt1dnZJsd9Mfl0guqw8Vt_FRg'; 
    $response = Http::get("https://generativelanguage.googleapis.com/v1beta/models?key={$apiKey}");
    return $response->json();
});