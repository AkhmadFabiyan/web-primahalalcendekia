<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class WilayahService
{
    /**
     * Get a list of provinces names.
     */
    public static function getProvinces(): array
    {
        $cached = Cache::get('wilayah_provinces_names');
        if ($cached !== null) {
            return $cached;
        }

        try {
            $response = Http::timeout(3)->get('https://sipedas.pertanian.go.id/api/wilayah/list_pro');
            if ($response->successful()) {
                $data = array_values($response->json());
                Cache::put('wilayah_provinces_names', $data, 86400);

                return $data;
            }
        } catch (\Exception $e) {
        }

        return [];
    }

    public static function getProvincesData(): array
    {
        $cached = Cache::get('wilayah_provinces_data');
        if ($cached !== null) {
            return $cached;
        }

        try {
            $response = Http::timeout(3)->get('https://sipedas.pertanian.go.id/api/wilayah/list_pro');
            if ($response->successful()) {
                $data = [];
                foreach ($response->json() as $code => $name) {
                    $data[] = ['code' => (string) $code, 'name' => $name];
                }
                Cache::put('wilayah_provinces_data', $data, 86400);

                return $data;
            }
        } catch (\Exception $e) {
        }

        return [];
    }

    public static function getCities(?string $provinceName): array
    {
        if (blank($provinceName)) {
            return [];
        }

        $cacheKey = 'wilayah_cities_'.Str::slug($provinceName);
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

        try {
            $provinces = self::getProvincesData();
            $province = collect($provinces)->firstWhere('name', $provinceName);

            if ($province) {
                $response = Http::timeout(3)->get("https://sipedas.pertanian.go.id/api/wilayah/list_kab?pro={$province['code']}");
                if ($response->successful() && $response->json('output')) {
                    $data = array_values($response->json('output'));
                    Cache::put($cacheKey, $data, 86400);

                    return $data;
                }
            }
        } catch (\Exception $e) {
        }

        return [];
    }
}
