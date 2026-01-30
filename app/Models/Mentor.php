<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    use HasFactory;

    protected $fillable = [
        'educator_id', 
        'name',
        'slug',
        'bio',
        'category',
        'image',
    ];

    // Relasi ke User (Educator)
    public function user()
    {
        return $this->belongsTo(User::class, 'educator_id', 'id');
    }

    // Relasi ke Chat Sessions
    public function chatSessions()
    {
        return $this->hasMany(ChatSession::class);
    }

    // --- TAMBAHKAN INI (YANG MENYEBABKAN ERROR) ---
    // Relasi ke Training Materials (PDF)
    // Nama fungsi 'materials' harus SAMA PERSIS dengan yang dipanggil di Controller
    public function materials()
    {
        return $this->hasMany(TrainingMaterial::class);
    }

    // Relasi ke Review
public function reviews()
{
    return $this->hasMany(Review::class);
}

// Helper untuk hitung rata-rata
public function getAverageRatingAttribute()
{
    return round($this->reviews()->avg('rating'), 1) ?? 0;
}
}