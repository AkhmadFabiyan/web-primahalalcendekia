<?php

namespace Tests\Feature;

use App\Domain\Tasks\Actions\CreateWorkflowTaskAction;
use App\Domain\Tasks\Actions\ReassignTaskAction;
use App\Domain\Tasks\Actions\StartTaskAction;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Client;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\TaskAssignmentHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TaskAssignmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure role exists for testing
        DB::table('roles')->insertOrIgnore([
            ['id' => Str::uuid()->toString(), 'name' => 'Admin Perusahaan', 'guard_name' => 'web'],
            ['id' => Str::uuid()->toString(), 'name' => 'Entry', 'guard_name' => 'web'],
        ]);
    }

    public function test_start_task_action_assigns_user_and_updates_status(): void
    {
        $client = Client::create([
            'business_id' => 'PHC-HAL-2024-0001',
            'company_name' => 'Test Client',
            'company_type' => 'PT',
            'business_sector' => 'Food',
            'address' => 'Test Address',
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

        $task = Task::create([
            'project_id' => $project->id,
            'responsible_role' => 'Entry',
            'task_type' => TaskType::SIHALAL_ENTRY,
            'title' => 'Test Task',
            'priority' => TaskPriority::MEDIUM,
            'status' => TaskStatus::TODO,
            'entered_at' => now(),
        ]);

        $user = User::factory()->create();
        $user->assignRole('Entry');

        $action = new StartTaskAction;
        $action->execute($task, $user);

        // Verify Task
        $task->refresh();
        $this->assertEquals(TaskStatus::IN_PROGRESS, $task->status);
        $this->assertEquals($user->id, $task->assigned_to);
        $this->assertNotNull($task->started_at);

        // Verify Project Assignment
        $assignment = ProjectAssignment::where('project_id', $project->id)
            ->where('assignment_role', 'Entry')
            ->first();

        $this->assertNotNull($assignment);
        $this->assertEquals($user->id, $assignment->user_id);
        $this->assertNull($assignment->ended_at);

        // Verify History
        $history = TaskAssignmentHistory::where('task_id', $task->id)->first();
        $this->assertNotNull($history);
        $this->assertNull($history->from_user_id);
        $this->assertEquals($user->id, $history->to_user_id);
    }

    public function test_project_role_pic_is_inherited_by_current_and_future_tasks(): void
    {
        $project = $this->createProject();
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perusahaan');

        $documentTask = $this->createTask($project, TaskType::DOCUMENT_UPLOAD);
        $governmentInvoiceTask = $this->createTask($project, TaskType::GOVERNMENT_INVOICE);

        app(StartTaskAction::class)->execute($documentTask, $admin);

        $this->assertEquals($admin->id, $governmentInvoiceTask->fresh()->assigned_to);

        $certificateTask = app(CreateWorkflowTaskAction::class)->execute(
            $project,
            TaskType::CERTIFICATE_UPLOAD,
        );

        $this->assertEquals($admin->id, $certificateTask->assigned_to);
        $this->assertDatabaseCount('project_assignments', 1);
        $this->assertDatabaseHas('project_assignments', [
            'project_id' => $project->id,
            'assignment_role' => 'Admin Perusahaan',
            'user_id' => $admin->id,
            'ended_at' => null,
        ]);
    }

    public function test_reassignment_changes_all_active_tasks_for_project_role(): void
    {
        $project = $this->createProject();
        $oldPic = User::factory()->create();
        $oldPic->assignRole('Admin Perusahaan');
        $newPic = User::factory()->create();
        $newPic->assignRole('Admin Perusahaan');

        $documentTask = $this->createTask($project, TaskType::DOCUMENT_UPLOAD);
        $governmentInvoiceTask = $this->createTask($project, TaskType::GOVERNMENT_INVOICE);
        app(StartTaskAction::class)->execute($documentTask, $oldPic);

        app(ReassignTaskAction::class)->execute(
            $documentTask->fresh(),
            $newPic,
            $oldPic,
            'Pergantian PIC Project',
        );

        $this->assertEquals($newPic->id, $documentTask->fresh()->assigned_to);
        $this->assertEquals($newPic->id, $governmentInvoiceTask->fresh()->assigned_to);
        $this->assertSame(1, ProjectAssignment::query()
            ->where('project_id', $project->id)
            ->where('assignment_role', 'Admin Perusahaan')
            ->whereNull('ended_at')
            ->count());
        $this->assertDatabaseHas('project_assignments', [
            'project_id' => $project->id,
            'assignment_role' => 'Admin Perusahaan',
            'user_id' => $newPic->id,
            'ended_at' => null,
        ]);
    }

    private function createProject(): Project
    {
        $client = Client::create([
            'business_id' => 'PHC-HAL-'.Str::upper(Str::random(8)),
            'company_name' => 'Test Client',
            'company_type' => 'PT',
            'business_sector' => 'Food',
            'address' => 'Test Address',
            'city' => 'Test',
            'province' => 'Test',
            'postal_code' => '123',
            'pic_name' => 'Test',
            'pic_phone' => '123',
            'pic_email' => Str::random(8).'@test.com',
            'client_type' => 'DIRECT',
        ]);

        return Project::create([
            'client_id' => $client->id,
            'project_name' => 'Test Project',
            'status' => 'ACTIVE',
            'service_type' => 'HALAL',
            'package_type' => 'REGULAR',
            'client_nominal' => 0,
            'payment_scheme' => 'FULL',
        ]);
    }

    private function createTask(Project $project, TaskType $taskType): Task
    {
        return Task::create([
            'project_id' => $project->id,
            'responsible_role' => $taskType->getResponsibleRole(),
            'task_type' => $taskType,
            'title' => $taskType->getLabel(),
            'priority' => TaskPriority::MEDIUM,
            'status' => TaskStatus::TODO,
            'entered_at' => now(),
        ]);
    }
}
