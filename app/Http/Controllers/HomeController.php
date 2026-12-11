<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request): View|string
    {
        $selectedCategory = $request->string('kategori')->trim()->toString();
        $selectedAudience = $request->string('audiens', 'all')->trim()->toString();
        $searchQuery = $request->string('q')->trim()->toString();

        $categories = Category::query()
            ->withCount(['publishedPosts'])
            ->orderBy('sort_order')
            ->get();

        $leadPost = Post::query()
            ->published()
            ->with(['category', 'author'])
            ->withCount('approvedComments')
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->first();

        $pinnedBulletins = Post::query()
            ->published()
            ->where('is_pinned', true)
            ->when($leadPost !== null, fn (Builder $query): Builder => $query->where('id', '!=', $leadPost->id))
            ->with(['category', 'author'])
            ->orderByDesc('is_urgent')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $isFiltering = $selectedCategory !== '' || ($selectedAudience !== '' && $selectedAudience !== 'all') || $searchQuery !== '';

        $posts = Post::query()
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
            ->when(! $isFiltering && $leadPost !== null, fn (Builder $query): Builder => $query->where('id', '!=', $leadPost->id))
            ->with(['category', 'author'])
            ->withCount('approvedComments')
            ->orderByDesc('is_urgent')
            ->orderByDesc('published_at')
            ->paginate(6)
            ->withQueryString();

        $upcomingAgendas = Agenda::query()
            ->published()
            ->upcoming()
            ->withCount('rsvps')
            ->limit(4)
            ->get();

        $nextAgenda = $upcomingAgendas->first();

        $view = view('home', [
            'categories' => $categories,
            'leadPost' => $leadPost,
            'pinnedBulletins' => $pinnedBulletins,
            'posts' => $posts,
            'upcomingAgendas' => $upcomingAgendas,
            'nextAgenda' => $nextAgenda,
            'selectedCategory' => $selectedCategory,
            'selectedAudience' => $selectedAudience ?: 'all',
            'searchQuery' => $searchQuery,
            'isFiltering' => $isFiltering,
        ]);

        if ($request->hasHeader('X-Fragment-Request')) {
            return $view->fragment('news-stream');
        }

        return $view;
    }
}
