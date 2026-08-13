<?php

namespace Tests\Feature;

use App\Domain\Workflow\Actions\AdvancePostAuditStatusAction;
use App\Enums\AuditorStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class PostAuditMilestoneTest extends TestCase
{
    use RefreshDatabase;

    public function test_fatwa_and_bpjph_milestones_must_run_in_order(): void
    {
        $project = Project::factory()->create(['status' => 'WAITING_GOVERNMENT_INVOICE']);
        $admin = User::factory()->create();
        $admin->givePermissionTo('Advance:PostAudit');
        Task::create([
            'project_id' => $project->id, 'task_type' => TaskType::GOVERNMENT_INVOICE,
            'responsible_role' => 'Admin Perusahaan', 'title' => 'Invoice Negara',
            'priority' => 'HIGH', 'status' => TaskStatus::IN_PROGRESS,
            'assigned_to' => $admin->id, 'entered_at' => now(),
        ]);
        WorkflowStep::create([
            'project_id' => $project->id, 'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B', 'track_code' => 'AUDITOR',
            'status' => AuditorStatus::AUDIT_REPORT_COMPLETED, 'is_required' => true,
        ]);
        $action = app(AdvancePostAuditStatusAction::class);

        try {
            $action->execute($project, $admin, AuditorStatus::WAITING_BPJPH_ISSUANCE);
            $this->fail('Tahap Fatwa seharusnya tidak dapat dilompati.');
        } catch (InvalidArgumentException $exception) {
            $this->assertStringContainsString('tidak dapat dilompati', $exception->getMessage());
        }

        $action->execute($project, $admin, AuditorStatus::WAITING_FATWA_SESSION);
        $action->execute($project, $admin, AuditorStatus::FATWA_SESSION_COMPLETED);
        $action->execute($project, $admin, AuditorStatus::WAITING_BPJPH_ISSUANCE);

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id, 'track_code' => 'AUDITOR',
            'status' => AuditorStatus::WAITING_BPJPH_ISSUANCE->value,
        ]);
    }
}
