<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasFactory;

    public const COVER_DIRECTORY = 'announcement-covers';

    protected $fillable = [
        'scholarship_id',
        'created_by',
        'image_path',
        'title',
        'body',
    ];

    public function coverUrl(): string
    {
        return $this->image_path
            ? route('media.announcements', [$this, basename($this->image_path)])
            : asset('images/cover-pengumuman.jpg');
    }

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
