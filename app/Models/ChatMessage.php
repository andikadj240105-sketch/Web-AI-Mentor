<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    // --- PASTE DI DALAM SINI ---

    protected $fillable = ['chat_session_id', 'sender', 'message', 'audio_path'];

    // Opsional: Relasi balik ke session
    public function session()
    {
        return $this->belongsTo(ChatSession::class);
    }

} // <--- Kurung tutup paling akhir