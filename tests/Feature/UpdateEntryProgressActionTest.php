<?php

namespace Tests\Feature;

use App\Domain\Tasks\Actions\StartTaskAction;
use App\Domain\Workflow\Actions\UpdateEntryProgressAction;
use App\Enums\EntryStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Client;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateEntryProgressActionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::findOrCreate('Entry');
        Role::findOrCreate('SPV Entry');
        Role::findOrCreate('Super Admin');
    }

    public function test_it_rejects_a_forward_status_jump()
    {
        $project = $this->createProject();
        $entryUser = User::factory()->create();
        $entryUser->assignRole('Entry');

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'ENTRY_PROGRESS',
            'workflow_lane' => 'A',
            'track_code' => 'ENTRY',
            'status' => EntryStatus::ENTRY_NOT_STARTED->value,
            'is_required' => true,
        ]);

        ProjectAssignment::create([
            'project_id' => $project->id,
            'user_id' => $entryUser->id,
            'assignment_role' => 'Entry',
            'assigned_by' => $entryUser->id,
            'assigned_at' => now(),
        ]);

        $action = app(UpdateEntryProgressAction::class);
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Status Entry tidak dapat dilompati');

        $action->execute($project, $entryUser, EntryStatus::SUBMITTED_TO_LPH, 'Langsung submit');
    }

    public function test_it_throws_exception_on_rollback_without_reason()
    {
        $project = $this->createProject();
        $entryUser = User::factory()->create();
        $entryUser->assignRole('Entry');

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'ENTRY_PROGRESS',
            'workflow_lane' => 'A',
            'track_code' => 'ENTRY',
            'status' => EntryStatus::DOCUMENTS_INCOMPLETE->value,
            'is_required' => true,
        ]);

        ProjectAssignment::create([
            'project_id' => $project->id,
            'user_id' => $entryUser->id,
            'assignment_role' => 'Entry',
            'assigned_by' => $entryUser->id,
            'assigned_at' => now(),
        ]);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Perubahan status mundur (rollback) wajib menyertakan alasan/catatan.');

        $action = app(UpdateEntryProgressAction::class);
        $action->execute($project, $entryUser, EntryStatus::WAITING_CLIENT_DOCUMENTS, '');
    }

    public function test_listener_sets_started_at_and_operational_on_task_start()
    {
        $project = $this->createProject('ACTIVE');
        $entryUser = User::factory()->create();
        $entryUser->assignRole('Entry');

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'ENTRY_PROGRESS',
            'workflow_lane' => 'A',
            'track_code' => 'ENTRY',
            'status' => EntryStatus::ENTRY_NOT_STARTED->value,
            'is_required' => true,
        ]);

        $task = Task::create([
            'project_id' => $project->id,
            'task_type' => TaskType::SIHALAL_ENTRY->value,
            'title' => 'Test Task',
            'priority' => 'MEDIUM',
            'responsible_role' => 'Entry',
            'status' => TaskStatus::TODO->value,
            'entered_at' => now(),
        ]);

        $action = new StartTaskAction;
        $action->execute($task, $entryUser); // This should dispatch TaskStarted and trigger listener

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'ENTRY',
        ]);

        $step = WorkflowStep::where('project_id', $project->id)->first();
        $this->assertNotNull($step->started_at);

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'status' => 'OPERATIONAL',
        ]);
    }

    private function createProject($status = 'ACTIVE')
    {
        $client = Client::create([
            'business_id' => 'PHC-HAL-2024-'.rand(1000, 9999),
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

        return Project::create([
            'client_id' => $client->id,
            'project_name' => 'Test Project',
            'status' => $status,
            'service_type' => 'HALAL',
            'package_type' => 'REGULAR',
            'client_nominal' => 0,
            'payment_scheme' => 'FULL',
        ]);
    }
}
