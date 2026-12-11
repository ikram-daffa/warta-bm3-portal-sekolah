<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewPostRequest;
use App\Models\Post;
use App\Models\PostRevision;
use Illuminate\Http\RedirectResponse;

class EditorialReviewController extends Controller
{
    public function __invoke(ReviewPostRequest $request, Post $post): RedirectResponse
    {
        $reviewer = $request->user();
        $validated = $request->validated();
        $previousStatus = $post->status;

        $nextStatus = match ($validated['decision']) {
            'publish' => Post::STATUS_PUBLISHED,
            'request_revision' => Post::STATUS_REVISION,
            default => Post::STATUS_DRAFT,
        };

        if ($nextStatus === Post::STATUS_PUBLISHED && $request->boolean('is_featured')) {
            Post::query()->where('id', '!=', $post->id)->where('is_featured', true)->update(['is_featured' => false]);
        }

        $post->update([
            'status' => $nextStatus,
            'reviewer_id' => $reviewer->id,
            'revision_note' => $nextStatus === Post::STATUS_REVISION ? trim($validated['note']) : null,
            'is_featured' => $nextStatus === Post::STATUS_PUBLISHED ? $request->boolean('is_featured') : false,
            'is_pinned' => $nextStatus === Post::STATUS_PUBLISHED ? $request->boolean('is_pinned') : false,
            'is_urgent' => $nextStatus === Post::STATUS_PUBLISHED ? $request->boolean('is_urgent') : false,
            'published_at' => $nextStatus === Post::STATUS_PUBLISHED ? ($post->published_at ?? now()) : null,
        ]);

        PostRevision::query()->create([
            'post_id' => $post->id,
            'actor_id' => $reviewer->id,
            'from_status' => $previousStatus,
            'to_status' => $nextStatus,
            'note' => $validated['note'] ?? match ($nextStatus) {
                Post::STATUS_PUBLISHED => 'Disetujui dan diterbitkan oleh Pembina.',
                default => 'Status publikasi ditarik kembali ke draf.',
            },
        ]);

        $message = match ($nextStatus) {
            Post::STATUS_PUBLISHED => "Artikel \"{$post->title}\" telah disetujui dan resmi terbit.",
            Post::STATUS_REVISION => 'Catatan revisi telah dikirimkan kembali ke dasbor redaktur siswa.',
            default => 'Artikel ditarik kembali menjadi draf.',
        };

        return redirect()->route('dashboard.index')->with('status', $message);
    }
}
