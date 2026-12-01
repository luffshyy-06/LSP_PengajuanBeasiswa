<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scholarship extends Model
{
    use HasFactory;

    public const COVER_DIRECTORY = 'scholarship-covers';

    protected $fillable = [
        'name',
        'periode',
        'description',
        'opens_at',
        'closes_at',
        'fee_amount',
        'created_by',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'opens_at' => 'datetime',
            'closes_at' => 'datetime',
            'fee_amount' => 'decimal:2',
        ];
    }

    public function scopeOpen(Builder $query): Builder
    {
        $now = now();

        return $query->where('opens_at', '<=', $now)->where('closes_at', '>=', $now);
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->where('closes_at', '<', now());
    }

    public function scopeForCatalogue(Builder $query): Builder
    {
        $now = now();

        return $query->where('closes_at', '>=', $now)
            ->orderByRaw('CASE WHEN opens_at > ? THEN 1 ELSE 0 END', [$now])
            ->orderByRaw('CASE WHEN opens_at > ? THEN opens_at ELSE closes_at END', [$now])
            ->orderBy('id');
    }

    public function isUpcoming(): bool
    {
        return $this->opens_at->isFuture();
    }

    public function isOpen(): bool
    {
        return now()->between($this->opens_at, $this->closes_at);
    }

    public function isClosed(): bool
    {
        return $this->closes_at->isPast();
    }

    public function coverUrl(): string
    {
        return $this->image_path
            ? route('media.scholarships', [$this, basename($this->image_path)])
            : asset('images/cover-beasiswa.jpg');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(ScholarshipApplication::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }
}
