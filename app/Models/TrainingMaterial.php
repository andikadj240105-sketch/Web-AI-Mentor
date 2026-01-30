<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingMaterial extends Model
{
    use HasFactory;

    // TAMBAHKAN INI (Daftar kolom yang aman untuk diisi)
    protected $fillable = [
        'mentor_id',
        'file_name',
        'file_path',
        'file_size',
        'status',
        'total_pages'
    ];

    // Relasi ke Mentor (sudah benar)
    public function mentor()
    {
        return $this->belongsTo(Mentor::class);
    }
}