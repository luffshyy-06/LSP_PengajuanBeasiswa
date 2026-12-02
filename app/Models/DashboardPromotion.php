<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardPromotion extends Model
{
    public const ID = 1;

    public const DIRECTORY = 'dashboard-promotions';

    public const MIME_TYPES = [
        'mp4' => 'video/mp4',
        'webm' => 'video/webm',
    ];

    protected $fillable = ['title', 'video_path'];

    public static function current(): self
    {
        return self::findOrFail(self::ID);
    }
}
