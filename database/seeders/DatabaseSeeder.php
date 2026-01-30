<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Mentor;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@aimentor.com',
            'password' => Hash::make('admin123'), // Sesuai Demo Box
            'role' => 'admin',
            'profession' => 'Super Admin'
        ]);

        // 2. Buat Akun Educator (Sarah)
        $educator = User::create([
            'name' => 'Sarah Wijaya',
            'email' => 'sarah@email.com', // Sesuai Demo Box
            'password' => Hash::make('educator123'),
            'role' => 'educator',
            'profession' => 'Career Coach'
        ]);

        // 3. Buat Akun User Biasa (Budi)
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'profession' => 'Student'
        ]);

        // 4. Buat Contoh Mentor (Milik Sarah)
        Mentor::create([
            'educator_id' => $educator->id,
            'name' => 'AI Mentor Karir',
            'slug' => 'ai-mentor-karir',
            'category' => 'Karir',
            'bio' => 'Membantu persiapan karir, interview, dan review CV.',
            'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=600&auto=format&fit=crop',
            'is_active' => true
        ]);
    }
}