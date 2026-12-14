<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'unit', 'bio'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_TEACHER = 'teacher';

    public const ROLE_EDITOR = 'editor';

    public const ROLE_STUDENT = 'student';

    /**
     * @return list<string>
     */
    public static function availableRoles(): array
    {
        return [
            self::ROLE_STUDENT,
            self::ROLE_EDITOR,
            self::ROLE_TEACHER,
            self::ROLE_ADMIN,
        ];
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'author_id');
    }

    public function reviewedPosts(): HasMany
    {
        return $this->hasMany(Post::class, 'reviewer_id');
    }

    public function agendas(): HasMany
    {
        return $this->hasMany(Agenda::class, 'creator_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function bookmarkedPosts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'bookmarks')->withTimestamps();
    }

    public function agendaRsvps(): HasMany
    {
        return $this->hasMany(AgendaRsvp::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isTeacher(): bool
    {
        return $this->role === self::ROLE_TEACHER;
    }

    public function isEditor(): bool
    {
        return $this->role === self::ROLE_EDITOR;
    }

    public function canAccessEditorialDesk(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_TEACHER, self::ROLE_EDITOR], true);
    }

    public function canPublishDirectly(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_TEACHER], true);
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Admin & Pembina Redaksi',
            self::ROLE_TEACHER => 'Guru & Staf Sekolah',
            self::ROLE_EDITOR => 'Redaktur OSIS & Jurnalistik',
            default => 'Siswa / Murid',
        };
    }
}
