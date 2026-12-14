<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostRevision;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        abort_if($user === null, 403);

        if (! $user->canAccessEditorialDesk()) {
            $bookmarkedPosts = $user->bookmarkedPosts()
                ->published()
                ->with(['category', 'author'])
                ->limit(6)
                ->get();

            $myRsvps = $user->agendaRsvps()
                ->with('agenda')
                ->latest()
                ->get();

            $myComments = $user->comments()
                ->with('post')
                ->latest()
                ->limit(8)
                ->get();

            return view('dashboard.reader', [
                'user' => $user,
                'bookmarkedPosts' => $bookmarkedPosts,
                'myRsvps' => $myRsvps,
                'myComments' => $myComments,
            ]);
        }

        $statusFilter = $request->string('status')->trim()->toString();

        $postsQuery = Post::query()
            ->with(['category', 'author', 'reviewer'])
            ->when(! $user->isAdmin(), fn (Builder $query): Builder => $query->where('author_id', $user->id))
            ->when($statusFilter !== '', fn (Builder $query): Builder => $query->where('status', $statusFilter))
            ->orderByRaw("CASE status WHEN 'pending_review' THEN 1 WHEN 'needs_revision' THEN 2 WHEN 'draft' THEN 3 ELSE 4 END")
            ->orderByDesc('updated_at');

        $posts = $postsQuery->paginate(10)->withQueryString();

        $pendingQueue = $user->isAdmin()
            ? Post::query()
                ->where('status', Post::STATUS_PENDING)
                ->with(['category', 'author'])
                ->orderBy('submitted_at')
                ->get()
            : collect();

        $agendas = Agenda::query()
            ->with('creator')
            ->withCount('rsvps')
            ->when(! $user->isAdmin(), fn (Builder $query): Builder => $query->where('creator_id', $user->id))
            ->orderByRaw("CASE status WHEN 'pending_review' THEN 1 ELSE 2 END")
            ->orderByDesc('starts_at')
            ->limit(12)
            ->get();

        $recentRevisions = PostRevision::query()
            ->with(['post', 'actor'])
            ->when(! $user->isAdmin(), function (Builder $query) use ($user): void {
                $query->whereHas('post', fn (Builder $postQuery): Builder => $postQuery->where('author_id', $user->id));
            })
            ->latest()
            ->limit(8)
            ->get();

        $categories = Category::query()->withCount('posts')->orderBy('sort_order')->get();
        $managedUsers = $user->isAdmin()
            ? User::query()->withCount('posts')->orderBy('role')->orderBy('name')->get()
            : collect();

        $summaryCounts = [
            'published' => Post::query()
                ->when(! $user->isAdmin(), fn (Builder $query): Builder => $query->where('author_id', $user->id))
                ->where('status', Post::STATUS_PUBLISHED)
                ->count(),
            'pending' => Post::query()
                ->when(! $user->isAdmin(), fn (Builder $query): Builder => $query->where('author_id', $user->id))
                ->where('status', Post::STATUS_PENDING)
                ->count(),
            'revision' => Post::query()
                ->when(! $user->isAdmin(), fn (Builder $query): Builder => $query->where('author_id', $user->id))
                ->where('status', Post::STATUS_REVISION)
                ->count(),
            'upcoming_agendas' => Agenda::query()->published()->upcoming()->count(),
        ];

        return view('dashboard.index', [
            'user' => $user,
            'posts' => $posts,
            'pendingQueue' => $pendingQueue,
            'agendas' => $agendas,
            'recentRevisions' => $recentRevisions,
            'categories' => $categories,
            'managedUsers' => $managedUsers,
            'summaryCounts' => $summaryCounts,
            'statusFilter' => $statusFilter,
        ]);
    }
}
