<?php

namespace Tests\Feature;

use App\Domain\Workflow\Actions\ApproveAuditReportAction;
use App\Domain\Workflow\Actions\RejectAuditReviewAction;
use App\Domain\Workflow\Actions\UpdateAuditorProgressAction;
use App\Domain\Workflow\Events\CompanionAuditSubmitted;
use App\Domain\Workflow\Events\WorkflowBCompleted;
use App\Enums\AuditFindingCategory;
use App\Enums\AuditFindingSeverity;
use App\Enums\AuditFindingStatus;
use App\Enums\AuditMethod;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\LphInstitute;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Events\TaskStarted;
use App\Listeners\CreateAuditorReviewTask;
use App\Models\AuditFinding;
use App\Models\AuditSchedule;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class AuditorReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_listener_creates_auditor_review_task()
    {
        $project = Project::factory()->create();

        $listener = app(CreateAuditorReviewTask::class);
        $listener->handle(new CompanionAuditSubmitted($project));

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDITOR_REVIEW->value,
            'status' => TaskStatus::TODO->value,
            'assigned_to' => null,
        ]);
    }

    public function test_update_auditor_progress_saves_metadata_and_limits_progress()
    {
        $project = Project::factory()->create();
        $user = User::factory()->create();
        Role::findOrCreate('Auditor');
        $user->assignRole('Auditor');

        ProjectAssignment::create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'assignment_role' => 'Auditor',
            'assigned_by' => $user->id,
            'assigned_at' => now(),
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::AUDITOR_REVIEW,
            'status' => TaskStatus::IN_PROGRESS,
            'assigned_to' => $user->id,
        ]);

        $step = WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::WAITING_FIELD_AUDIT->value,
            'is_required' => true,
        ]);

        app(UpdateAuditorProgressAction::class)->execute(
            $project,
            $user,
            AuditorStatus::FIELD_AUDIT_COMPLETED,
            'Dr. Budi',
            LphInstitute::BRAWIJAYA
        );

        $this->assertDatabaseHas('workflow_steps', [
            'id' => $step->id,
            'status' => AuditorStatus::FIELD_AUDIT_COMPLETED->value,
        ]);

        $this->assertDatabaseHas('workflow_histories', [
            'workflow_step_id' => $step->id,
            'metadata->auditor_name' => 'Dr. Budi',
            'metadata->lph_name' => 'Brawijaya',
        ]);

        $this->expectException(AuthorizationException::class);
        $this->expectExceptionMessage('Milestone Auditor 82%–100% hanya dapat diubah oleh Admin Perusahaan.');

        app(UpdateAuditorProgressAction::class)->execute(
            $project,
            $user,
            AuditorStatus::HALAL_CERTIFICATE_ISSUED,
            'Dr. Budi',
            LphInstitute::BRAWIJAYA
        );
    }

    public function test_reject_audit_review_action()
    {
        $project = Project::factory()->create();
        $user = User::factory()->create();

        Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::AUDITOR_REVIEW->value,
            'status' => TaskStatus::IN_PROGRESS->value,
            'assigned_to' => $user->id,
        ]);

        $finding = AuditFinding::create([
            'project_id' => $project->id,
            'finding_number' => 1,
            'title' => 'Test Finding',
            'description' => 'Test Description',
            'category' => AuditFindingCategory::DOCUMENT->value,
            'severity' => AuditFindingSeverity::MINOR->value,
            'status' => AuditFindingStatus::RESOLVED->value,
            'created_by' => $user->id,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::FIELD_AUDIT_COMPLETED->value,
            'is_required' => true,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'COMPANION_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::ASSISTANCE_COMPLETED->value,
            'is_required' => true,
        ]);

        app(RejectAuditReviewAction::class)->execute(
            $project,
            $user,
            [$finding->id],
            'Dr. Siti',
            LphInstitute::ESQ,
            'Perlu bukti perbaikan tambahan'
        );

        $this->assertDatabaseHas('audit_findings', [
            'id' => $finding->id,
            'status' => AuditFindingStatus::IN_PROGRESS->value,
        ]);

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDITOR_REVIEW->value,
            'status' => TaskStatus::COMPLETED->value,
        ]);

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_ASSISTANCE->value,
            'status' => TaskStatus::TODO->value,
            'assigned_to' => null,
        ]);

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::WAITING_CORRECTIVE_EVIDENCE->value,
        ]);

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::WAITING_CLIENT_CORRECTION->value,
        ]);

        $revisionTask = Task::query()
            ->where('project_id', $project->id)
            ->where('task_type', TaskType::AUDIT_ASSISTANCE->value)
            ->firstOrFail();
        event(new TaskStarted($revisionTask, $user));

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::WAITING_CLIENT_CORRECTION->value,
        ]);
    }

    public function test_approve_audit_report_action()
    {
        Event::fake([WorkflowBCompleted::class]);

        $project = Project::factory()->create();
        $user = User::factory()->create();

        Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::AUDITOR_REVIEW->value,
            'status' => TaskStatus::IN_PROGRESS->value,
            'assigned_to' => $user->id,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::CORRECTION_ACCEPTED->value,
            'is_required' => true,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'COMPANION_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::ASSISTANCE_COMPLETED->value,
            'is_required' => true,
        ]);

        AuditSchedule::create([
            'project_id' => $project->id,
            'scheduled_at' => now(),
            'location' => 'Jakarta',
            'audit_method' => AuditMethod::ONLINE->value,
            'is_current' => true,
            'created_by' => $user->id,
        ]);

        app(ApproveAuditReportAction::class)->execute(
            $project,
            $user,
            'Dr. Andi',
            LphInstitute::JANEETA
        );

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDITOR_REVIEW->value,
            'status' => TaskStatus::COMPLETED->value,
        ]);

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::AUDIT_REPORT_COMPLETED->value,
        ]);

        Event::assertDispatched(WorkflowBCompleted::class, function ($event) use ($project) {
            return $event->project->id === $project->id;
        });
    }
}
