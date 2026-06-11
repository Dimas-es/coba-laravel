<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a newly created comment in storage.
     */
    public function store(Request $request, string $postId): RedirectResponse
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        // Pastikan post ada
        Post::findOrFail($postId);

        Comment::create([
            'body' => $request->body,
            'user_id' => auth()->id(),
            'post_id' => $postId,
        ]);

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    /**
     * Remove the specified comment from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $comment = Comment::findOrFail($id);

        // Proteksi: Hanya Admin ATAU pemilik komentar yang bisa menghapus
        if (auth()->user()->role !== 'admin' && auth()->id() !== $comment->user_id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus komentar ini.');
        }

        $comment->delete();

        return redirect()->back()->with('success', 'Komentar berhasil dihapus!');
    }
}
