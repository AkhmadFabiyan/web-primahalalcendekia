<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index(Request $request)
    {
        $urls = [
            [
                'loc' => url('/'),
                'lastmod' => now()->tz('UTC')->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '1.0'
            ],
            [
                'loc' => url('/klien'),
                'lastmod' => now()->tz('UTC')->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8'
            ]
        ];

        return response()->view('sitemap', [
            'urls' => $urls
        ])->header('Content-Type', 'text/xml');
    }
}
