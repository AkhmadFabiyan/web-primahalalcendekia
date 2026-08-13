<?php

namespace Tests\Feature;

use App\Domain\Projects\Events\ProjectActivated;
use App\Domain\Workflow\Events\WorkflowACompleted;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\EntryStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Events\TaskStarted;
use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateAuditSchedulingTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_opens_document_and_audit_scheduling_in_parallel_on_project_activation()
    {
        $client = Client::create([
            'business_id' => 'PHC-HAL-2024-1111',
            'company_name' => 'Test Client',
            'company_type' => 'PT',
            'business_sector' => 'Food',
            'address' => 'Test',
            'city' => 'Test',
            'province' => 'Test',
            'postal_code' => '123',
            'pic_name' => 'Test',
            'pic_phone' => '123',
            'pic_email' => 'client@test.com',
            'client_type' => 'DIRECT',
        ]);

        $project = Project::create([
            'client_id' => $client->id,
            'project_name' => 'Test Project',
            'status' => 'ACTIVE',
            'service_type' => 'HALAL',
            'package_type' => 'REGULAR',
            'client_nominal' => 0,
            'payment_scheme' => 'FULL',
        ]);

        event(new ProjectActivated($project));

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::DOCUMENT_UPLOAD->value,
            'status' => TaskStatus::TODO->value,
            'assigned_to' => null,
        ]);
        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_SCHEDULING->value,
            'status' => TaskStatus::TODO->value,
            'assigned_to' => null,
        ]);

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'ENTRY',
            'status' => EntryStatus::ENTRY_NOT_STARTED->value,
        ]);

        $documentTask = Task::query()
            ->where('project_id', $project->id)
            ->where('task_type', TaskType::DOCUMENT_UPLOAD->value)
            ->firstOrFail();
        $admin = User::factory()->create();
        event(new TaskStarted($documentTask, $admin));

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'ENTRY',
            'status' => EntryStatus::WAITING_CLIENT_DOCUMENTS->value,
        ]);
        $this->assertDatabaseMissing('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::SIHALAL_CREDENTIAL_ENTRY->value,
        ]);

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::WAITING_AUDIT_SCHEDULE->value,
        ]);

        $this->assertDatabaseHas('workflow_histories', [
            'project_id' => $project->id,
            'to_status' => CompanionStatus::COMPANION_NOT_PROCESSED->value,
            'reason' => 'Inisialisasi Workflow Audit',
        ]);

        $this->assertDatabaseHas('workflow_histories', [
            'project_id' => $project->id,
            'to_status' => CompanionStatus::WAITING_AUDIT_SCHEDULE->value,
            'reason' => 'Project aktif; Booking Jadwal Audit dibuka paralel dengan Workflow Entry.',
        ]);

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::AUDITOR_NOT_PROCESSED->value,
        ]);

        $this->assertDatabaseHas('workflow_histories', [
            'project_id' => $project->id,
            'to_status' => AuditorStatus::AUDITOR_NOT_PROCESSED->value,
            'reason' => 'Inisialisasi Workflow Audit (Auditor)',
        ]);

        // Approval Entry tidak boleh membuat antrean audit kedua.
        $actor = User::factory()->create();
        event(new WorkflowACompleted($project, $actor));
        event(new WorkflowACompleted($project, $actor));

        $this->assertEquals(1, Task::where('task_type', TaskType::AUDIT_SCHEDULING->value)->count());

        // Project activation remains idempotent.
        event(new ProjectActivated($project));

        $this->assertEquals(1, Task::where('task_type', TaskType::DOCUMENT_UPLOAD->value)->count());
        $this->assertEquals(1, WorkflowStep::where('track_code', 'COMPANION')->count());
        $this->assertEquals(1, WorkflowStep::where('track_code', 'AUDITOR')->count());
    }
}
