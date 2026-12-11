<?php

namespace App\Models;

use Database\Factories\AgendaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'creator_id',
    'title',
    'slug',
    'category',
    'target_audience',
    'department_scope',
    'description',
    'location',
    'organizer',
    'starts_at',
    'ends_at',
    'is_all_day',
    'is_featured',
    'status',
    'registration_link',
])]
class Agenda extends Model
{
    /** @use HasFactory<AgendaFactory> */
    use HasFactory;

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_PENDING = 'pending_review';

    public const STATUS_CANCELLED = 'cancelled';

    protected $attributes = [
        'status' => self::STATUS_PUBLISHED,
        'category' => 'akademik',
        'target_audience' => 'all',
        'department_scope' => 'Semua Jurusan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_all_day' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Agenda $agenda): void {
            if (blank($agenda->slug)) {
                $agenda->slug = static::generateUniqueSlug($agenda->title, $agenda->id);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'agenda-bm3';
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

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(AgendaRsvp::class);
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    #[Scope]
    protected function upcoming(Builder $query): Builder
    {
        return $query->where('ends_at', '>=', now())->orderBy('starts_at');
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'lomba' => 'Kompetisi & Lomba',
            'osis' => 'Kegiatan OSIS & Ekskul',
            'industri' => 'Kunjungan Industri & PKL',
            'acara_sekolah' => 'Acara Resmi Sekolah',
            default => 'Kalender Akademik',
        };
    }

    public function audienceLabel(): string
    {
        return match ($this->target_audience) {
            'students' => 'Siswa',
            'teachers' => 'Guru & Staf',
            'parents' => 'Orang Tua / Wali',
            default => 'Semua Warga BM3',
        };
    }

    public function timingState(): string
    {
        $now = now();

        if ($this->status === self::STATUS_CANCELLED) {
            return 'cancelled';
        }

        if ($now->between($this->starts_at, $this->ends_at)) {
            return 'ongoing';
        }

        if ($this->starts_at->gt($now)) {
            return 'upcoming';
        }

        return 'past';
    }

    public function timingLabel(): string
    {
        return match ($this->timingState()) {
            'cancelled' => 'Dibatalkan',
            'ongoing' => 'Sedang Berlangsung',
            'upcoming' => 'Akan Datang',
            default => 'Telah Selesai',
        };
    }

    public function googleCalendarUrl(): string
    {
        $startFormat = $this->is_all_day
            ? $this->starts_at->format('Ymd')
            : $this->starts_at->copy()->utc()->format('Ymd\THis\Z');

        $endFormat = $this->is_all_day
            ? $this->ends_at->copy()->addDay()->format('Ymd')
            : $this->ends_at->copy()->utc()->format('Ymd\THis\Z');

        $details = trim($this->description."\n\nPenyelenggara: {$this->organizer}\nSasaran: {$this->department_scope}");

        return 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE',
            'text' => "[Warta BM3] {$this->title}",
            'dates' => "{$startFormat}/{$endFormat}",
            'details' => $details,
            'location' => $this->location.', SMK Bina Mandiri Multimedia',
            'ctz' => config('app.timezone', 'Asia/Jakarta'),
        ]);
    }

    public function toIcsContent(): string
    {
        $uid = "agenda-{$this->id}-{$this->slug}@warta-bm3.local";
        $dtStamp = now()->utc()->format('Ymd\THis\Z');
        $dtStart = $this->starts_at->copy()->utc()->format('Ymd\THis\Z');
        $dtEnd = $this->ends_at->copy()->utc()->format('Ymd\THis\Z');

        $escapeIcs = static function (string $value): string {
            $normalized = str_replace(["\r\n", "\r", "\n"], '\\n', trim($value));

            return addcslashes($normalized, ',;');
        };

        $summary = $escapeIcs("[SMK BM3] {$this->title}");
        $description = $escapeIcs("{$this->description}\nPenyelenggara: {$this->organizer}\nLingkup: {$this->department_scope}");
        $location = $escapeIcs("{$this->location}, SMK Bina Mandiri Multimedia");

        return implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//SMK Bina Mandiri Multimedia//Warta BM3//ID',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            "UID:{$uid}",
            "DTSTAMP:{$dtStamp}",
            "DTSTART:{$dtStart}",
            "DTEND:{$dtEnd}",
            "SUMMARY:{$summary}",
            "DESCRIPTION:{$description}",
            "LOCATION:{$location}",
            'STATUS:CONFIRMED',
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        ]);
    }
}
