<?php

namespace App\Http\Controllers;

use App\Models\Short;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ShortController extends Controller
{
    public function create()
    {
        return view('short.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url',
        ]);

        $short = Short::createShortUrl($request->original_url);

        return response()->redirectToRoute('short.show', Str::after($short->short_url, '/s/'));
    }

    public function show($shortUrl)
    {
        $short = Short::where('short_url', '/s/' . $shortUrl)->first();

        return view('short.show', [
            'short' => route('short.redirect', Str::after($short->short_url, '/s/')),
        ]);
    }
}
