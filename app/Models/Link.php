<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Link extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'original_url',
        'code',
    ];

    /**
     * Boot the model and register event listeners.
     *
     * Automatically generates a unique 6-character alphanumeric code
     * when a new link is being created if no code is provided.
     */
    protected static function booted(): void
    {
        static::creating(function (Link $link) {
            if (empty($link->code)) {
                $link->code = self::generateUniqueCode();
            }
        });
    }

    /**
     * Generate a unique random alphanumeric code.
     *
     * @param int $length The length of the code to generate.
     * @return string A unique code not yet present in the database.
     */
    public static function generateUniqueCode(int $length = 6): string
    {
        do {
            $code = Str::random($length);
        } while (self::where('code', $code)->exists());

        return $code;
    }

    /**
     * Get the user that owns the link.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the transitions (click logs) for the link.
     *
     * @return HasMany<Transition, $this>
     */
    public function transitions(): HasMany
    {
        return $this->hasMany(Transition::class);
    }

    /**
     * Get the full short URL for this link.
     *
     * @return string
     */
    public function getShortUrlAttribute(): string
    {
        return url($this->code);
    }
}
