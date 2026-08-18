<?php

namespace App\Services;

use App\Models\LandingPage;
use Illuminate\Support\Facades\Cache;

class LandingPageContentService
{
    public const CACHE_KEY = 'public_landing_page_content';

    /** @return array{application_logo_url: string, hero_image_url: string, hero_image_alt: string, client_logos: array<int, array{url: string, alt: string}>, gallery_images: array<int, array{url: string, alt: string}>} */
    public function get(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addHour(), function (): array {
            $page = LandingPage::query()
                ->with('media')
                ->where('key', LandingPage::DEFAULT_KEY)
                ->first();

            $hero = $page?->getFirstMedia('hero');
            $clientLogos = $page?->getMedia('client-logos') ?? collect();
            $gallery = $page?->getMedia('gallery') ?? collect();

            return [
                'application_logo_url' => $page?->getFirstMediaUrl('application-logo') ?: asset('landing/logo.png'),
                'hero_image_url' => $hero?->getUrl() ?: asset('landing/hero-phc.jpg'),
                'hero_image_alt' => $hero?->name ?: 'Tim Konsultan Prima Halal Cendekia',
                'client_logos' => $clientLogos
                    ->map(fn ($media): array => [
                        'url' => $media->getUrl(),
                        'alt' => $media->name ?: 'Logo klien Prima Halal Cendekia',
                    ])
                    ->values()
                    ->all(),
                'gallery_images' => $gallery->isNotEmpty()
                    ? $gallery
                        ->map(fn ($media): array => [
                            'url' => $media->getUrl(),
                            'alt' => $media->name ?: 'Dokumentasi Prima Halal Cendekia',
                        ])
                        ->values()
                        ->all()
                    : collect(range(1, 6))
                        ->map(fn (int $index): array => [
                            'url' => asset("landing/dok-{$index}.jpg"),
                            'alt' => "Dokumentasi {$index}",
                        ])
                        ->all(),
            ];
        });
    }

    public function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
