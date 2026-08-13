<?php

namespace Tests\Feature;

use App\Domain\Workflow\Actions\CompleteAuditAssistanceAction;
use App\Domain\Workflow\Actions\SaveAuditFindingAction;
use App\Domain\Workflow\Actions\SubmitAuditResultAction;
use App\Enums\AuditFindingCategory;
use App\Enums\AuditFindingSeverity;
use App\Enums\AuditFindingStatus;
use App\Enums\AuditMethod;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditSchedule;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class SequentialAuditWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_and_finding_stages_cannot_be_skipped(): void
    {
        $project = Project::factory()->create(['status' => 'OPERATIONAL']);
        $pendamping = User::factory()->create();
        AuditSchedule::create([
            'project_id' => $project->id, 'scheduled_at' => now(), 'location' => 'Lokasi',
            'audit_method' => AuditMethod::OFFLINE, 'is_current' => true, 'created_by' => $pendamping->id,
        ]);
        WorkflowStep::create([
            'project_id' => $project->id, 'step_code' => 'COMPANION_PROGRESS', 'workflow_lane' => 'B',
            'track_code' => 'COMPANION', 'status' => CompanionStatus::AUDIT_IN_PROGRESS, 'is_required' => true,
        ]);
        WorkflowStep::create([
            'project_id' => $project->id, 'step_code' => 'AUDITOR_PROGRESS', 'workflow_lane' => 'B',
            'track_code' => 'AUDITOR', 'status' => AuditorStatus::WAITING_FIELD_AUDIT, 'is_required' => true,
        ]);
        Task::create([
            'project_id' => $project->id, 'task_type' => TaskType::AUDIT_ASSISTANCE,
            'responsible_role' => 'Pendamping Auditor', 'title' => 'Pendampingan Audit',
            'priority' => 'HIGH', 'status' => TaskStatus::IN_PROGRESS,
            'assigned_to' => $pendamping->id, 'entered_at' => now(),
        ]);

        $findingAction = app(SaveAuditFindingAction::class);
        $finding = $findingAction->execute($project, $pendamping, [
            'title' => 'Temuan', 'description' => 'Perlu diperbaiki',
            'category' => AuditFindingCategory::DOCUMENT, 'severity' => AuditFindingSeverity::MINOR,
            'status' => AuditFindingStatus::ACCEPTED,
        ]);
        $this->assertSame(AuditFindingStatus::OPEN, $finding->status);

        try {
            $findingAction->advanceStatus($project, $pendamping, $finding->id, AuditFindingStatus::RESOLVED);
            $this->fail('Temuan seharusnya tidak dapat melompati IN_PROGRESS.');
        } catch (InvalidArgumentException $exception) {
            $this->assertStringContainsString('tidak dapat dilompati', $exception->getMessage());
        }

        $findingAction->advanceStatus($project, $pendamping, $finding->id, AuditFindingStatus::IN_PROGRESS);
        $findingAction->advanceStatus($project, $pendamping, $finding->id, AuditFindingStatus::RESOLVED);
        app(CompleteAuditAssistanceAction::class)->execute($project, $pendamping);

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id, 'track_code' => 'COMPANION',
            'status' => CompanionStatus::AUDIT_COMPLETED->value,
        ]);

        app(SubmitAuditResultAction::class)->execute($project, $pendamping);

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id, 'task_type' => TaskType::AUDITOR_REVIEW->value,
            'status' => TaskStatus::TODO->value,
        ]);
    }
}
