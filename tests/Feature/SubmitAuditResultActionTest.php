<?php

namespace Tests\Feature;

use App\Domain\Workflow\Actions\SubmitAuditResultAction;
use App\Domain\Workflow\Events\CompanionAuditSubmitted;
use App\Enums\AuditFindingCategory;
use App\Enums\AuditFindingSeverity;
use App\Enums\AuditFindingStatus;
use App\Enums\AuditMethod;
use App\Enums\CompanionStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditChecklistItem;
use App\Models\AuditFinding;
use App\Models\AuditSchedule;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use InvalidArgumentException;
use Tests\TestCase;

class SubmitAuditResultActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_throws_if_no_active_schedule()
    {
        $project = Project::factory()->create();
        $user = User::factory()->create();

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Tidak dapat submit: belum ada jadwal audit yang aktif.');

        app(SubmitAuditResultAction::class)->execute($project, $user);
    }

    public function test_it_throws_if_required_checklist_incomplete()
    {
        $project = Project::factory()->create();
        $user = User::factory()->create();

        AuditSchedule::create([
            'project_id' => $project->id,
            'scheduled_at' => now(),
            'location' => 'Loc',
            'audit_method' => AuditMethod::ONLINE->value,
            'is_current' => true,
            'created_by' => $user->id,
        ]);

        AuditChecklistItem::create([
            'project_id' => $project->id,
            'stage' => 'PREPARATION',
            'label' => 'Wajib',
            'is_required' => true,
            'is_completed' => false,
        ]);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Tidak dapat submit: terdapat checklist wajib yang belum diselesaikan.');

        app(SubmitAuditResultAction::class)->execute($project, $user);
    }

    public function test_it_throws_if_corrective_evidence_is_still_in_progress()
    {
        $project = Project::factory()->create();
        $user = User::factory()->create();

        AuditSchedule::create([
            'project_id' => $project->id,
            'scheduled_at' => now(),
            'location' => 'Loc',
            'audit_method' => AuditMethod::ONLINE->value,
            'is_current' => true,
            'created_by' => $user->id,
        ]);

        AuditFinding::create([
            'project_id' => $project->id,
            'finding_number' => 1,
            'title' => 'T1',
            'description' => 'D1',
            'category' => AuditFindingCategory::DOCUMENT->value,
            'severity' => AuditFindingSeverity::MINOR->value,
            'status' => AuditFindingStatus::IN_PROGRESS->value,
            'created_by' => $user->id,
        ]);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Tidak dapat submit: masih ada bukti perbaikan temuan yang belum dikirim.');

        app(SubmitAuditResultAction::class)->execute($project, $user);
    }

    public function test_it_submits_successfully_and_dispatches_event()
    {
        Event::fake([CompanionAuditSubmitted::class]);

        $project = Project::factory()->create();
        $user = User::factory()->create();

        AuditSchedule::create([
            'project_id' => $project->id,
            'scheduled_at' => now(),
            'location' => 'Loc',
            'audit_method' => AuditMethod::ONLINE->value,
            'is_current' => true,
            'created_by' => $user->id,
        ]);

        AuditChecklistItem::create([
            'project_id' => $project->id,
            'stage' => 'PREPARATION',
            'label' => 'Wajib',
            'is_required' => true,
            'is_completed' => true,
            'completed_at' => now(),
            'completed_by' => $user->id,
        ]);

        AuditFinding::create([
            'project_id' => $project->id,
            'finding_number' => 1,
            'title' => 'T1',
            'description' => 'D1',
            'category' => AuditFindingCategory::DOCUMENT->value,
            'severity' => AuditFindingSeverity::MINOR->value,
            'status' => AuditFindingStatus::RESOLVED->value,
            'created_by' => $user->id,
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_ASSISTANCE->value,
            'status' => TaskStatus::IN_PROGRESS->value,
            'assigned_to' => $user->id,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'COMPANION_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::AUDIT_COMPLETED->value,
            'is_required' => true,
        ]);

        app(SubmitAuditResultAction::class)->execute($project, $user);

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_ASSISTANCE->value,
            'status' => TaskStatus::COMPLETED->value,
        ]);

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::ASSISTANCE_COMPLETED->value,
        ]);

        $this->assertDatabaseHas('workflow_histories', [
            'project_id' => $project->id,
            'to_status' => CompanionStatus::ASSISTANCE_COMPLETED->value,
            'reason' => 'Submit hasil pendampingan audit',
        ]);

        Event::assertDispatched(CompanionAuditSubmitted::class, function ($event) use ($project) {
            return $event->project->id === $project->id;
        });
    }
}
