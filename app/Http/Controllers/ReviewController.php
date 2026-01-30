<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'mentor_id' => 'required|exists:mentors,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        // Cek apakah user sudah pernah review mentor ini? (Opsional, agar 1 user 1 review)
        $existingReview = Review::where('user_id', Auth::id())
                                ->where('mentor_id', $request->mentor_id)
                                ->first();

        if ($existingReview) {
            // Jika sudah ada, update saja
            $existingReview->update([
                'rating' => $request->rating,
                'comment' => $request->comment
            ]);
            $message = 'Ulasan Anda berhasil diperbarui!';
        } else {
            // Jika belum, buat baru
            Review::create([
                'user_id' => Auth::id(),
                'mentor_id' => $request->mentor_id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);
            $message = 'Terima kasih atas ulasan Anda!';
        }

        return back()->with('success', $message);
    }
}