<?php

namespace App\Models;

use Illuminate\Support\Str;
use App\Actions\GenerateShortUrlAction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Short extends Model
{
    /** @use HasFactory<\Database\Factories\ShortFactory> */
    use HasFactory;

    protected $guarded = [];

    public static function createShortUrl($originalUrl)
    {
        $shortUrl = app(GenerateShortUrlAction::class)->handle();

        return self::create([
            'short_url' => '/s/' . $shortUrl,
            'original_url' => $originalUrl,
        ]);
    }
}
