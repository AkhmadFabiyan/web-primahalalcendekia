<?php

namespace Tests\Feature;

use App\Domain\Workflow\Actions\ReviewEntryAction;
use App\Domain\Workflow\Events\WorkflowACompleted;
use App\Enums\EntryStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Client;
use App\Models\Project;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ReviewEntryActionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::findOrCreate('Entry');
        Role::findOrCreate('SPV Entry');
        Role::findOrCreate('Super Admin');
    }

    public function test_it_approves_entry()
    {
        Event::fake([WorkflowACompleted::class]);

        $project = $this->createProject();
        $spvUser = User::factory()->create();
        $spvUser->assignRole('SPV Entry');

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'ENTRY_PROGRESS',
            'workflow_lane' => 'A',
            'track_code' => 'ENTRY',
            'status' => EntryStatus::SUBMITTED_TO_LPH->value,
            'is_required' => true,
        ]);

        $task = Task::create([
            'project_id' => $project->id,
            'task_type' => TaskType::SPV_ENTRY_REVIEW->value,
            'title' => 'Review',
            'priority' => 'MEDIUM',
            'responsible_role' => 'SPV Entry',
            'assigned_to' => $spvUser->id,
            'status' => TaskStatus::IN_PROGRESS->value,
            'entered_at' => now(),
        ]);

        $action = app(ReviewEntryAction::class);
        $action->execute($task, $spvUser, true);

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'status' => EntryStatus::ENTRY_COMPLETED->value,
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => TaskStatus::COMPLETED->value,
        ]);

        Event::assertDispatched(WorkflowACompleted::class);
    }

    public function test_it_rejects_entry_and_creates_new_task()
    {
        $project = $this->createProject();
        $spvUser = User::factory()->create();
        $spvUser->assignRole('SPV Entry');

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'ENTRY_PROGRESS',
            'workflow_lane' => 'A',
            'track_code' => 'ENTRY',
            'status' => EntryStatus::SUBMITTED_TO_LPH->value,
            'is_required' => true,
        ]);

        $task = Task::create([
            'project_id' => $project->id,
            'task_type' => TaskType::SPV_ENTRY_REVIEW->value,
            'title' => 'Review',
            'priority' => 'MEDIUM',
            'responsible_role' => 'SPV Entry',
            'assigned_to' => $spvUser->id,
            'status' => TaskStatus::IN_PROGRESS->value,
            'entered_at' => now(),
        ]);

        $action = app(ReviewEntryAction::class);
        $action->execute($task, $spvUser, false, 'Perbaiki dokumen SJPH');

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'status' => EntryStatus::DOCUMENT_REVISION->value,
        ]);

        $this->assertDatabaseHas('workflow_histories', [
            'project_id' => $project->id,
            'reason' => 'Perbaiki dokumen SJPH',
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => TaskStatus::COMPLETED->value,
        ]);

        // Assert new resubmit task is created
        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::SIHALAL_ENTRY->value,
            'status' => TaskStatus::TODO->value,
            'assigned_to' => null,
        ]);
    }

    public function test_it_requires_reason_on_rejection()
    {
        $project = $this->createProject();
        $spvUser = User::factory()->create();
        $spvUser->assignRole('SPV Entry');

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'ENTRY_PROGRESS',
            'workflow_lane' => 'A',
            'track_code' => 'ENTRY',
            'status' => EntryStatus::SUBMITTED_TO_LPH->value,
            'is_required' => true,
        ]);

        $task = Task::create([
            'project_id' => $project->id,
            'task_type' => TaskType::SPV_ENTRY_REVIEW->value,
            'title' => 'Review',
            'priority' => 'MEDIUM',
            'responsible_role' => 'SPV Entry',
            'assigned_to' => $spvUser->id,
            'status' => TaskStatus::IN_PROGRESS->value,
            'entered_at' => now(),
        ]);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Alasan revisi wajib diisi saat menolak (Revisi).');

        $action = app(ReviewEntryAction::class);
        $action->execute($task, $spvUser, false, '');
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
