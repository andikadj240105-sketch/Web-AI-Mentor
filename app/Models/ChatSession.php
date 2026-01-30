<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatSession extends Model
{
    use HasFactory;

    // --- PASTE DI DALAM SINI (ANTARA KURUNG BUKA DAN TUTUP) ---

    protected $fillable = ['user_id', 'mentor_id', 'title'];

    public function messages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function mentor()
    {
        return $this->belongsTo(Mentor::class);
    }

} // <--- Pastikan kurung tutup ini ada di paling akhir