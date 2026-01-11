<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $ticketId)
    {
        $request->validate([
            'message' => 'required'
        ]);

        Comment::create([
            'ticket_id' => $ticketId,
            'user_id' => auth()->id(),
            'message' => $request->message
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }
}