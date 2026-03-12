<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller {
    public function store(Request $request, $product_id) {
        $request->validate(['komentar' => 'required']);
        Comment::create([
            'user_id' => auth()->id(),
            'product_id' => $product_id,
            'komentar' => $request->komentar,
            'parent_id' => $request->parent_id // Untuk balasan admin
        ]);
        return back()->with('success', 'Komentar berhasil dikirim!');
    }
}