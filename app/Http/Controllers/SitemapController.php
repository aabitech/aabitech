<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'lastmod' => '2026-10-15T12:39:18+00:00'],
            ['loc' => route('tools'), 'lastmod' => '2026-10-15T12:39:18+00:00'],
            ['loc' => route('about'), 'lastmod' => '2026-10-15T12:39:18+00:00'],
            ['loc' => route('contact'), 'lastmod' => '2026-10-15T12:39:18+00:00'],
            ['loc' => route('privacy-policy'), 'lastmod' => '2026-10-15T12:39:18+00:00'],
            ['loc' => route('terms'), 'lastmod' => '2026-10-15T12:39:18+00:00'],
        ]);

        Category::query()
            ->where('status', true)
            ->orderBy('id')
            ->get(['slug', 'updated_at'])
            ->each(fn (Category $category) => $urls->push([
                'loc' => route('tools.category', ['slug' => $category->slug]),
                'lastmod' => $category->updated_at?->toAtomString(),
            ]));

        Tool::query()
            ->where('status', true)
            ->withMax('seoSections', 'updated_at')
            ->orderBy('id')
            ->get(['id', 'slug', 'updated_at'])
            ->each(function (Tool $tool) use ($urls) {
                $lastmod = collect([
                    $tool->updated_at,
                    $tool->seo_sections_max_updated_at,
                ])
                    ->filter()
                    ->max();

                $urls->push([
                    'loc' => route('tools.tool', ['slug' => $tool->slug]),
                    'lastmod' => $lastmod
                        ? \Illuminate\Support\Carbon::parse($lastmod)->toAtomString()
                        : null,
                ]);
            });

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }


}