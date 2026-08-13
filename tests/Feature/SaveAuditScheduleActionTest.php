<?php

namespace Tests\Feature;

use App\Domain\Workflow\Actions\SaveAuditScheduleAction;
use App\Enums\AuditMethod;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditSchedule;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class SaveAuditScheduleActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_new_schedule_and_updates_workflow()
    {
        $project = Project::factory()->create();
        $user = User::factory()->create();

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'COMPANION_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::AUDIT_PREPARATION->value,
            'is_required' => true,
        ]);
        WorkflowStep::create([
            'project_id' => $project->id, 'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B', 'track_code' => 'AUDITOR',
            'status' => AuditorStatus::DOCUMENT_REVIEW->value, 'is_required' => true,
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_SCHEDULING->value,
            'status' => TaskStatus::IN_PROGRESS->value,
            'assigned_to' => $user->id,
        ]);

        $data = [
            'scheduled_at' => now()->addDays(2),
            'location' => 'Jakarta',
            'audit_method' => AuditMethod::OFFLINE->value,
            'notes' => 'Test notes',
        ];

        $schedule = app(SaveAuditScheduleAction::class)->execute($project, $user, $data);

        $this->assertDatabaseHas('audit_schedules', [
            'id' => $schedule->id,
            'project_id' => $project->id,
            'is_current' => true,
        ]);

        $this->assertDatabaseHas('audit_schedule_histories', [
            'audit_schedule_id' => $schedule->id,
            'reason' => null,
        ]);

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::AUDIT_SCHEDULED->value,
        ]);

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_SCHEDULING->value,
            'status' => TaskStatus::IN_PROGRESS->value,
        ]);

        $this->assertDatabaseMissing('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_ASSISTANCE->value,
        ]);
    }

    public function test_it_replaces_existing_schedule_and_requires_reason()
    {
        $project = Project::factory()->create();
        $user = User::factory()->create();

        $existingSchedule = AuditSchedule::create([
            'project_id' => $project->id,
            'scheduled_at' => now()->addDays(1),
            'location' => 'Bandung',
            'audit_method' => AuditMethod::ONLINE->value,
            'is_current' => true,
            'created_by' => $user->id,
        ]);

        ProjectAssignment::create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'assignment_role' => 'Pendamping Auditor',
            'assigned_by' => $user->id,
            'assigned_at' => now(),
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'COMPANION_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::AUDIT_SCHEDULED->value,
            'is_required' => true,
        ]);

        $data = [
            'scheduled_at' => now()->addDays(3),
            'location' => 'Jakarta',
            'audit_method' => AuditMethod::OFFLINE->value,
        ];

        try {
            app(SaveAuditScheduleAction::class)->execute($project, $user, $data);
            $this->fail('Reschedule tanpa alasan seharusnya ditolak.');
        } catch (InvalidArgumentException $exception) {
            $this->assertStringContainsString('alasan', $exception->getMessage());
        }

        $newSchedule = app(SaveAuditScheduleAction::class)->execute($project, $user, $data, 'Ubah jadwal');

        $this->assertDatabaseHas('audit_schedules', [
            'id' => $existingSchedule->id,
            'is_current' => false,
        ]);

        $this->assertDatabaseHas('audit_schedules', [
            'id' => $newSchedule->id,
            'is_current' => true,
        ]);

        $this->assertDatabaseHas('audit_schedule_histories', [
            'audit_schedule_id' => $newSchedule->id,
            'reason' => 'Ubah jadwal',
        ]);
    }
}
