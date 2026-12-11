<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->isPublished(), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:5', 'max:800'],
        ]);

        Comment::query()->create([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
            'body' => trim($validated['body']),
            'is_approved' => true,
        ]);

        return redirect()
            ->to(route('posts.show', $post).'#diskusi')
            ->with('status', 'Tanggapan kamu telah ditambahkan ke kolom diskusi pembaca.');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && ($user->isAdmin() || $comment->user_id === $user->id), 403);

        $post = $comment->post;
        $comment->delete();

        return redirect()
            ->to(route('posts.show', $post).'#diskusi')
            ->with('status', 'Tanggapan berhasil dihapus.');
    }
}
