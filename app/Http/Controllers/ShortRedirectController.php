<?php

namespace App\Http\Controllers;

use App\Models\Short;
use Illuminate\Http\Request;

class ShortRedirectController extends Controller
{
    public function __invoke($shortUrl)
    {
        $short = Short::where('short_url', '/s/' . $shortUrl)->first();

        return redirect($short->original_url);
    }
}
