<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function index(Request $request): View|string
    {
        $selectedCategory = $request->string('kategori')->trim()->toString();
        $selectedAudience = $request->string('audiens', 'all')->trim()->toString();
        $searchQuery = $request->string('q')->trim()->toString();
        $sortBy = $request->string('urut', 'terbaru')->trim()->toString();

        $categories = Category::query()
            ->withCount(['publishedPosts'])
            ->orderBy('sort_order')
            ->get();

        $postsQuery = Post::query()
            ->published()
            ->forAudience($selectedAudience)
            ->when($selectedCategory !== '', function (Builder $query) use ($selectedCategory): void {
                $query->whereHas('category', fn (Builder $categoryQuery): Builder => $categoryQuery->where('slug', $selectedCategory));
            })
            ->when($searchQuery !== '', function (Builder $query) use ($searchQuery): void {
                $escaped = addcslashes($searchQuery, '%_\\');
                $query->where(function (Builder $subQuery) use ($escaped): void {
                    $subQuery
                        ->where('title', 'like', "%{$escaped}%")
                        ->orWhere('excerpt', 'like', "%{$escaped}%")
                        ->orWhere('body', 'like', "%{$escaped}%");
                });
            })
            ->with(['category', 'author'])
            ->withCount('approvedComments');

        if ($sortBy === 'populer') {
            $postsQuery->orderByDesc('views_count')->orderByDesc('published_at');
        } else {
            $postsQuery->orderByDesc('is_pinned')->orderByDesc('published_at');
        }

        $posts = $postsQuery->paginate(9)->withQueryString();

        $view = view('posts.index', [
            'categories' => $categories,
            'posts' => $posts,
            'selectedCategory' => $selectedCategory,
            'selectedAudience' => $selectedAudience ?: 'all',
            'searchQuery' => $searchQuery,
            'sortBy' => $sortBy,
        ]);

        if ($request->hasHeader('X-Fragment-Request')) {
            return $view->fragment('archive-results');
        }

        return $view;
    }

    public function show(Request $request, Post $post): View
    {
        Gate::authorize('view', $post);

        if ($post->isPublished()) {
            $viewedKey = "viewed_post_{$post->id}";
            if (! $request->session()->has($viewedKey)) {
                $post->increment('views_count');
                $request->session()->put($viewedKey, true);
            }
        }

        $post->load([
            'category',
            'author',
            'reviewer',
            'approvedComments.user',
            'revisions.actor',
        ]);

        $isBookmarked = $request->user() !== null
            && $post->bookmarks()->where('user_id', $request->user()->id)->exists();

        $relatedPosts = Post::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->with(['category', 'author'])
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        if ($relatedPosts->count() < 3) {
            $fallbackPosts = Post::query()
                ->published()
                ->whereNotIn('id', $relatedPosts->pluck('id')->push($post->id))
                ->with(['category', 'author'])
                ->orderByDesc('published_at')
                ->limit(3 - $relatedPosts->count())
                ->get();

            $relatedPosts = $relatedPosts->concat($fallbackPosts);
        }

        return view('posts.show', [
            'post' => $post,
            'isBookmarked' => $isBookmarked,
            'relatedPosts' => $relatedPosts,
        ]);
    }
}
