<?php

namespace Tests\Feature;

use App\Domain\Workflow\Actions\RecordScheduledAuditFindingAction;
use App\Domain\Workflow\Actions\FinishAuditAssistanceAction;
use App\Enums\AuditFindingCategory;
use App\Enums\AuditFindingSeverity;
use App\Enums\AuditFindingStatus;
use App\Enums\AuditMethod;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditSchedule;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecordScheduledAuditFindingActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_recording_a_finding_does_not_complete_audit_until_finish_is_clicked(): void
    {
        Role::findOrCreate('Pendamping Auditor', 'web');

        $project = Project::factory()->create(['status' => 'OPERATIONAL']);
        $pendamping = User::factory()->create();
        $pendamping->assignRole('Pendamping Auditor');

        ProjectAssignment::query()->create([
            'project_id' => $project->id,
            'user_id' => $pendamping->id,
            'assignment_role' => 'Pendamping Auditor',
            'assigned_by' => $pendamping->id,
            'assigned_at' => now(),
        ]);

        AuditSchedule::query()->create([
            'project_id' => $project->id,
            'scheduled_at' => now(),
            'location' => 'Lokasi Audit',
            'audit_method' => AuditMethod::OFFLINE,
            'is_current' => true,
            'created_by' => $pendamping->id,
        ]);

        WorkflowStep::query()->create([
            'project_id' => $project->id,
            'step_code' => 'COMPANION_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::AUDIT_SCHEDULED,
            'is_required' => true,
        ]);
        WorkflowStep::query()->create([
            'project_id' => $project->id,
            'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::WAITING_FIELD_AUDIT,
            'is_required' => true,
        ]);

        Task::query()->create([
            'project_id' => $project->id,
            'assigned_to' => $pendamping->id,
            'responsible_role' => 'Pendamping Auditor',
            'task_type' => TaskType::AUDIT_ASSISTANCE,
            'title' => TaskType::AUDIT_ASSISTANCE->getLabel(),
            'priority' => TaskPriority::HIGH,
            'status' => TaskStatus::TODO,
            'entered_at' => now(),
        ]);

        $finding = app(RecordScheduledAuditFindingAction::class)->execute($project, $pendamping, [
            'title' => 'Dokumen tidak sesuai',
            'description' => 'Dokumen produksi perlu dikoreksi.',
            'category' => AuditFindingCategory::DOCUMENT,
            'severity' => AuditFindingSeverity::MINOR,
        ]);

        $this->assertSame(AuditFindingStatus::OPEN, $finding->status);
        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::AUDIT_IN_PROGRESS->value,
        ]);
        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::WAITING_FIELD_AUDIT->value,
        ]);
        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_ASSISTANCE->value,
            'status' => TaskStatus::IN_PROGRESS->value,
        ]);
        $this->assertDatabaseMissing('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDITOR_REVIEW->value,
        ]);

        app(FinishAuditAssistanceAction::class)->execute($project, $pendamping);

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::ASSISTANCE_COMPLETED->value,
        ]);
        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::NONCONFORMITY_FOUND->value,
        ]);
        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_ASSISTANCE->value,
            'status' => TaskStatus::COMPLETED->value,
        ]);
        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDITOR_REVIEW->value,
            'status' => TaskStatus::TODO->value,
        ]);
    }
}
