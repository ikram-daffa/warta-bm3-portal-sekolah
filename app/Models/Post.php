<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'category_id',
    'author_id',
    'reviewer_id',
    'title',
    'slug',
    'excerpt',
    'body',
    'cover_image',
    'cover_caption',
    'status',
    'target_audience',
    'is_featured',
    'is_pinned',
    'is_urgent',
    'revision_note',
    'reading_time_minutes',
    'views_count',
    'submitted_at',
    'published_at',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING = 'pending_review';

    public const STATUS_REVISION = 'needs_revision';

    public const STATUS_PUBLISHED = 'published';

    protected $attributes = [
        'status' => self::STATUS_DRAFT,
        'target_audience' => 'all',
        'reading_time_minutes' => 1,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_pinned' => 'boolean',
            'is_urgent' => 'boolean',
            'reading_time_minutes' => 'integer',
            'views_count' => 'integer',
            'submitted_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            if (blank($post->slug)) {
                $post->slug = static::generateUniqueSlug($post->title, $post->id);
            }

            $post->reading_time_minutes = static::calculateReadingTime($post->body ?? '');
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'artikel-bm3';
        $slug = $baseSlug;
        $counter = 2;

        while (static::query()
            ->when($ignoreId !== null, fn (Builder $query): Builder => $query->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public static function calculateReadingTime(string $htmlOrText): int
    {
        $plainText = trim(strip_tags($htmlOrText));

        if ($plainText === '') {
            return 1;
        }

        $wordCount = count(preg_split('/\s+/u', $plainText, -1, PREG_SPLIT_NO_EMPTY) ?: []);

        return max(1, (int) ceil($wordCount / 190));
    }

    public static function sanitizeEditorialHtml(string $content): string
    {
        $trimmed = trim($content);

        if ($trimmed === '') {
            return '';
        }

        if (! str_contains($trimmed, '<')) {
            $paragraphs = preg_split('/\R{2,}/u', $trimmed) ?: [$trimmed];

            return collect($paragraphs)
                ->map(fn (string $paragraph): string => '<p>'.nl2br(e(trim($paragraph))).'</p>')
                ->implode("\n");
        }

        $allowedTags = '<p><br><strong><b><em><i><u><h2><h3><h4><ul><ol><li><blockquote><a><code><pre>';
        $stripped = strip_tags($trimmed, $allowedTags);

        $cleaned = preg_replace('/\son\w+\s*=\s*(["\']).*?\1/iu', '', $stripped) ?? $stripped;
        $cleaned = preg_replace('/\sstyle\s*=\s*(["\']).*?\1/iu', '', $cleaned) ?? $cleaned;
        $cleaned = preg_replace('/href\s*=\s*(["\'])\s*javascript:[^"\']*\1/iu', 'href="#"', $cleaned) ?? $cleaned;

        return $cleaned;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(PostRevision::class)->latest();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('is_approved', true)->latest();
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    #[Scope]
    protected function forAudience(Builder $query, ?string $audience): Builder
    {
        if (blank($audience) || $audience === 'all') {
            return $query;
        }

        return $query->whereIn('target_audience', ['all', $audience]);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && $this->published_at !== null
            && $this->published_at->lte(now());
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLISHED => 'Terbit',
            self::STATUS_PENDING => 'Menunggu Kurasi',
            self::STATUS_REVISION => 'Perlu Revisi',
            default => 'Draf',
        };
    }

    public function audienceLabel(): string
    {
        return match ($this->target_audience) {
            'students' => 'Khusus Siswa',
            'teachers' => 'Guru & Staf',
            'parents' => 'Orang Tua / Wali',
            default => 'Semua Warga BM3',
        };
    }

    public function coverUrl(): string
    {
        if (filled($this->cover_image)) {
            if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://') || str_starts_with($this->cover_image, '/')) {
                return $this->cover_image;
            }

            return asset('storage/'.$this->cover_image);
        }

        return asset('images/covers/osis-newsroom.jpg');
    }

    public function wordCount(): int
    {
        $plainText = trim(strip_tags($this->body ?? ''));

        if ($plainText === '') {
            return 0;
        }

        return count(preg_split('/\s+/u', $plainText, -1, PREG_SPLIT_NO_EMPTY) ?: []);
    }
}
