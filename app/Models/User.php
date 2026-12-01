<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * A user account in the POS (staff). Login is added in TFA8.
 */
#[Fillable(['username', 'full_name', 'avatar'])]
class User extends Model
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    public const PLACEHOLDER = 'images/avatar-placeholder.svg';

    /**
     * URL of the prepared avatar on the public disk, or the placeholder
     * when none was uploaded (or the file is missing).
     */
    public function avatarUrl(): string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::disk('public')->url($this->avatar);
        }

        return asset(self::PLACEHOLDER);
    }

    /**
     * Filter by username or full name (used by the search box).
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if ($term === null || trim($term) === '') {
            return $query;
        }

        $like = '%'.trim($term).'%';

        return $query->where(fn (Builder $q) => $q
            ->where('username', 'like', $like)
            ->orWhere('full_name', 'like', $like));
    }
}
