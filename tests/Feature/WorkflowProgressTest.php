<?php

namespace Tests\Feature;

use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\EntryStatus;
use App\Models\Project;
use App\Models\WorkflowStep;
use App\Support\WorkflowProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkflowProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_total_workflow_progress_uses_30_30_40_weights(): void
    {
        $project = Project::factory()->create();

        foreach ([
            'ENTRY' => EntryStatus::WAITING_CLIENT_DOCUMENTS->value,
            'COMPANION' => CompanionStatus::ASSISTANCE_COMPLETED->value,
            'AUDITOR' => AuditorStatus::AUDIT_REPORT_COMPLETED->value,
        ] as $track => $status) {
            WorkflowStep::query()->create([
                'project_id' => $project->id,
                'step_code' => $track.'_PROGRESS',
                'workflow_lane' => $track === 'ENTRY' ? 'A' : 'B',
                'track_code' => $track,
                'status' => $status,
                'is_required' => true,
            ]);
        }

        $progress = WorkflowProgress::forProject($project);

        $this->assertSame(10, $progress['ENTRY']);
        $this->assertSame(100, $progress['COMPANION']);
        $this->assertSame(75, $progress['AUDITOR']);
        $this->assertSame(63.0, $progress['total']);
        $this->assertSame('63%', WorkflowProgress::format($progress['total']));
    }

    public function test_missing_workflow_lane_has_zero_progress(): void
    {
        $progress = WorkflowProgress::forProject(Project::factory()->create());

        $this->assertSame(0, $progress['ENTRY']);
        $this->assertSame(0, $progress['COMPANION']);
        $this->assertSame(0, $progress['AUDITOR']);
        $this->assertSame(0.0, $progress['total']);
    }
}
