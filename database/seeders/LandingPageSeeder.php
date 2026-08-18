<?php

namespace Database\Seeders;

use App\Models\LandingPage;
use Illuminate\Database\Seeder;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        $landingPage = LandingPage::withTrashed()->firstOrCreate([
            'key' => LandingPage::DEFAULT_KEY,
        ]);

        if ($landingPage->trashed()) {
            $landingPage->restore();
        }
    }
}
