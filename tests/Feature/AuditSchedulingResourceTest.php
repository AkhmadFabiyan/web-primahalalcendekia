<?php

namespace Tests\Feature;

use App\Enums\AuditMethod;
use App\Enums\CompanionStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Filament\Resources\AuditFindings\AuditFindingResource;
use App\Filament\Resources\AuditSchedulings\AuditSchedulingResource;
use App\Filament\Resources\AuditSchedulings\Pages\ListAuditSchedulings;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuditSchedulingResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_initial_booking_has_no_schedule_change_reason_but_reschedule_requires_it(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $companion = User::factory()->create();
        $companion->assignRole('Pendamping Auditor');
        $project = Project::factory()->create();
        ProjectAssignment::create([
            'project_id' => $project->id,
            'user_id' => $companion->id,
            'assignment_role' => 'Pendamping Auditor',
            'assigned_by' => $companion->id,
            'assigned_at' => now(),
        ]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_SCHEDULING,
            'responsible_role' => 'Pendamping Auditor',
            'status' => TaskStatus::IN_PROGRESS,
            'assigned_to' => $companion->id,
            'started_at' => now(),
        ]);
        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'COMPANION_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::AUDIT_PREPARATION,
            'is_required' => true,
        ]);

        Livewire::actingAs($companion)
            ->test(ListAuditSchedulings::class)
            ->mountTableAction('schedule', $task)
            ->assertMountedActionModalSee([
                'Atur Jadwal Audit',
                'Tanggal Audit',
                'Metode Audit',
                'Lokasi / Tautan Audit',
                'Catatan',
            ])
            ->assertDontSee('Alasan Perubahan Jadwal')
            ->setTableActionData([
                'scheduled_at' => now()->addDays(2)->format('Y-m-d'),
                'audit_method' => AuditMethod::OFFLINE->value,
                'location' => 'Kantor Klien',
                'notes' => 'Booking pertama',
            ])
            ->callMountedTableAction()
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('audit_schedule_histories', [
            'project_id' => $project->id,
            'reason' => null,
        ]);
        $this->assertSame(
            now()->addDays(2)->startOfDay()->format('Y-m-d H:i:s'),
            $project->auditSchedules()->where('is_current', true)->firstOrFail()->scheduled_at->format('Y-m-d H:i:s'),
        );
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => TaskStatus::IN_PROGRESS->value,
        ]);
        $this->assertDatabaseMissing('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_ASSISTANCE->value,
        ]);

        Livewire::actingAs($companion)
            ->test(ListAuditSchedulings::class)
            ->mountTableAction('reschedule', $task->fresh())
            ->assertMountedActionModalSee([
                'Tanggal Audit Baru',
                'Alasan Perubahan Jadwal',
            ]);

        Livewire::actingAs($companion)
            ->test(ListAuditSchedulings::class)
            ->mountTableAction('finish_booking', $task->fresh())
            ->callMountedTableAction()
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => TaskStatus::COMPLETED->value,
        ]);
        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_ASSISTANCE->value,
            'status' => TaskStatus::TODO->value,
        ]);
    }

    public function test_booking_and_assistance_share_one_continuous_row_while_findings_only_show_auditor_review(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $this->actingAs($user);

        $project = Project::factory()->create();
        $booking = Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_SCHEDULING,
            'status' => TaskStatus::COMPLETED,
            'entered_at' => now()->subMinute(),
        ]);
        $assistance = Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_ASSISTANCE,
            'status' => TaskStatus::TODO,
            'entered_at' => now(),
        ]);

        $this->assertSame([$assistance->id], AuditSchedulingResource::getEloquentQuery()->pluck('id')->all());
        $this->assertFalse(AuditSchedulingResource::getEloquentQuery()->whereKey($booking->id)->exists());
        $this->assertFalse(AuditFindingResource::getEloquentQuery()->whereKey($assistance->id)->exists());

        $review = Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::AUDITOR_REVIEW,
            'status' => TaskStatus::TODO,
        ]);

        $this->assertSame([$review->id], AuditFindingResource::getEloquentQuery()->pluck('id')->all());
    }

    public function test_unstarted_booking_only_exposes_start_process(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $project = Project::factory()->create();
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_SCHEDULING,
            'responsible_role' => 'Pendamping Auditor',
            'status' => TaskStatus::TODO,
        ]);
        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'COMPANION_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::AUDIT_PREPARATION,
            'is_required' => true,
        ]);

        Livewire::actingAs($user)
            ->test(ListAuditSchedulings::class)
            ->assertTableActionVisible('start', $task)
            ->assertTableActionHidden('mark_evidence_incomplete', $task)
            ->assertTableActionHidden('schedule', $task)
            ->assertTableActionHidden('reschedule', $task)
            ->assertTableActionHidden('finish_booking', $task);
    }
}
