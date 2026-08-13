<?php

namespace Tests\Feature;

use App\Models\User;
use CerealKiller97\FilamentBugReports\Models\BugReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BugReportUserContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_bug_report_supports_the_application_uuid_user(): void
    {
        $user = User::factory()->create();
        $report = BugReport::query()->create([
            'title' => 'Laporan pengujian',
            'steps' => ['Buka halaman pengujian'],
            'app_version' => '1.0.0',
            'role' => 'Super Admin',
            'user_id' => $user->id,
        ]);

        $this->assertSame(User::class, config('bug-reports.user_model'));
        $this->assertSame($user->id, $report->user_id);
        $this->assertTrue($report->user->is($user));
    }
}
