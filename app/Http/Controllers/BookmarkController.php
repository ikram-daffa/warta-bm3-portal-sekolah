<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function index(Request $request): View
    {
        $posts = $request->user()
            ->bookmarkedPosts()
            ->published()
            ->with(['category', 'author'])
            ->latest('bookmarks.created_at')
            ->paginate(9);

        return view('bookmarks.index', [
            'posts' => $posts,
        ]);
    }

    public function toggle(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->isPublished(), 404);

        $existing = Bookmark::query()
            ->where('user_id', $request->user()->id)
            ->where('post_id', $post->id)
            ->first();

        if ($existing !== null) {
            $existing->delete();

            return back()->with('status', 'Artikel dihapus dari daftar bacaan tersimpan.');
        }

        Bookmark::query()->create([
            'user_id' => $request->user()->id,
            'post_id' => $post->id,
        ]);

        return back()->with('status', 'Artikel disimpan ke daftar bacaan kamu.');
    }
}
