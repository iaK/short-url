<?php

namespace App\Actions;

use Illuminate\Support\Str;

class GenerateShortUrlAction
{
    public static function handle()
    {
        return Str::random(6);
    }
}
