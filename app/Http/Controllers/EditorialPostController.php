<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostRevision;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EditorialPostController extends Controller
{
    /**
     * @return array<string, string>
     */
    private function coverPresets(): array
    {
        return [
            '/images/covers/pplg-competition.jpg' => 'Foto Liputan Lab & Kompetisi PPLG',
            '/images/covers/academic-edaran.jpg' => 'Foto Meja Edaran & Jadwal Akademik',
            '/images/covers/multimedia-showcase.jpg' => 'Foto Pameran & Siaran Multimedia',
            '/images/covers/osis-newsroom.jpg' => 'Foto Ruang Redaksi OSIS & Jurnalistik',
            '/images/covers/parent-rapor.jpg' => 'Foto Ruang Konsultasi Rapor Orang Tua',
            '/images/covers/industry-pkl.jpg' => 'Foto Lokakarya Industri & Persiapan PKL',
        ];
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Post::class);

        return view('dashboard.posts.form', [
            'post' => new Post([
                'target_audience' => 'all',
                'cover_image' => '/images/covers/osis-newsroom.jpg',
            ]),
            'categories' => Category::query()->orderBy('sort_order')->get(),
            'coverPresets' => $this->coverPresets(),
            'isEdit' => false,
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $coverPath = $validated['cover_preset'] ?? '/images/covers/osis-newsroom.jpg';
        if ($request->hasFile('cover_upload')) {
            $coverPath = $request->file('cover_upload')->store('covers', 'public');
        }

        $desiredAction = $validated['submit_action'];
        $status = match (true) {
            $desiredAction === 'publish' && $user->canPublishDirectly() => Post::STATUS_PUBLISHED,
            in_array($desiredAction, ['submit', 'publish'], true) => Post::STATUS_PENDING,
            default => Post::STATUS_DRAFT,
        };

        if ($user->isAdmin() && $request->boolean('is_featured') && $status === Post::STATUS_PUBLISHED) {
            Post::query()->where('is_featured', true)->update(['is_featured' => false]);
        }

        $post = Post::query()->create([
            'category_id' => $validated['category_id'],
            'author_id' => $user->id,
            'reviewer_id' => $status === Post::STATUS_PUBLISHED ? $user->id : null,
            'title' => trim($validated['title']),
            'slug' => Post::generateUniqueSlug($validated['title']),
            'excerpt' => trim($validated['excerpt']),
            'body' => Post::sanitizeEditorialHtml($validated['body']),
            'cover_image' => $coverPath,
            'cover_caption' => $validated['cover_caption'] ?? null,
            'status' => $status,
            'target_audience' => $validated['target_audience'] ?? 'all',
            'is_featured' => $user->isAdmin() && $request->boolean('is_featured'),
            'is_pinned' => $user->isAdmin() && $request->boolean('is_pinned'),
            'is_urgent' => $user->isAdmin() && $request->boolean('is_urgent'),
            'submitted_at' => in_array($status, [Post::STATUS_PENDING, Post::STATUS_PUBLISHED], true) ? now() : null,
            'published_at' => $status === Post::STATUS_PUBLISHED ? now() : null,
        ]);

        PostRevision::query()->create([
            'post_id' => $post->id,
            'actor_id' => $user->id,
            'from_status' => null,
            'to_status' => $status,
            'note' => match ($status) {
                Post::STATUS_PUBLISHED => 'Naskah langsung diterbitkan oleh '.$user->roleLabel().'.',
                Post::STATUS_PENDING => 'Naskah diajukan ke Meja Redaksi untuk kurasi Pembina.',
                default => 'Draf awal disimpan oleh penulis.',
            },
        ]);

        $flashMessage = match ($status) {
            Post::STATUS_PUBLISHED => 'Artikel berita resmi diterbitkan ke portal publik.',
            Post::STATUS_PENDING => 'Naskah berhasil dikirim ke Meja Redaksi dan menunggu persetujuan Pembina.',
            default => 'Draf artikel berhasil disimpan.',
        };

        return redirect()->route('dashboard.index')->with('status', $flashMessage);
    }

    public function edit(Request $request, Post $post): View
    {
        Gate::authorize('update', $post);

        $post->load(['revisions.actor', 'reviewer']);

        return view('dashboard.posts.form', [
            'post' => $post,
            'categories' => Category::query()->orderBy('sort_order')->get(),
            'coverPresets' => $this->coverPresets(),
            'isEdit' => true,
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();
        $previousStatus = $post->status;

        $coverPath = $post->cover_image;
        if ($request->hasFile('cover_upload')) {
            $coverPath = $request->file('cover_upload')->store('covers', 'public');
        } elseif (filled($validated['cover_preset'] ?? null)) {
            $coverPath = $validated['cover_preset'];
        }

        $desiredAction = $validated['submit_action'];
        $nextStatus = match (true) {
            $desiredAction === 'publish' && $user->canPublishDirectly() => Post::STATUS_PUBLISHED,
            in_array($desiredAction, ['submit', 'publish'], true) => Post::STATUS_PENDING,
            default => Post::STATUS_DRAFT,
        };

        if ($user->isAdmin() && $request->boolean('is_featured') && $nextStatus === Post::STATUS_PUBLISHED) {
            Post::query()->where('id', '!=', $post->id)->where('is_featured', true)->update(['is_featured' => false]);
        }

        $post->update([
            'category_id' => $validated['category_id'],
            'title' => trim($validated['title']),
            'excerpt' => trim($validated['excerpt']),
            'body' => Post::sanitizeEditorialHtml($validated['body']),
            'cover_image' => $coverPath,
            'cover_caption' => $validated['cover_caption'] ?? null,
            'status' => $nextStatus,
            'target_audience' => $validated['target_audience'] ?? $post->target_audience ?? 'all',
            'is_featured' => $user->isAdmin() ? $request->boolean('is_featured') : $post->is_featured,
            'is_pinned' => $user->isAdmin() ? $request->boolean('is_pinned') : $post->is_pinned,
            'is_urgent' => $user->isAdmin() ? $request->boolean('is_urgent') : $post->is_urgent,
            'revision_note' => $nextStatus === Post::STATUS_PENDING ? null : $post->revision_note,
            'reviewer_id' => $nextStatus === Post::STATUS_PUBLISHED ? $user->id : $post->reviewer_id,
            'submitted_at' => $nextStatus === Post::STATUS_PENDING ? now() : $post->submitted_at,
            'published_at' => $nextStatus === Post::STATUS_PUBLISHED ? ($post->published_at ?? now()) : null,
        ]);

        if ($previousStatus !== $nextStatus) {
            PostRevision::query()->create([
                'post_id' => $post->id,
                'actor_id' => $user->id,
                'from_status' => $previousStatus,
                'to_status' => $nextStatus,
                'note' => $nextStatus === Post::STATUS_PENDING
                    ? 'Penulis memperbarui naskah dan mengirim ulang ke Meja Redaksi.'
                    : 'Pembaruan status naskah oleh penulis/redaksi.',
            ]);
        }

        return redirect()->route('dashboard.index')
            ->with('status', 'Perubahan naskah artikel telah disimpan.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $post->delete();

        return redirect()->route('dashboard.index')
            ->with('status', 'Naskah artikel telah dihapus dari meja redaksi.');
    }
}
