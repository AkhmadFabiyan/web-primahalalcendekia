<?php

namespace Tests\Feature;

use App\Domain\Documents\Actions\SaveSihalalCredentialAction;
use App\Domain\Documents\Actions\UploadDocumentAction;
use App\Domain\Workflow\Events\EntryHandoverCompleted;
use App\Enums\EntryStatus;
use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Client;
use App\Models\DocumentType;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SaveSihalalCredentialActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_saves_credentials_and_encrypts_them()
    {
        Event::fake();
        Storage::fake('public');

        $client = Client::create([
            'business_id' => 'PHC-HAL-2024-0001',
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
            'project_number' => 'PRJ/PHC/2024/0001-01',
            'project_name' => 'Test Project',
            'status' => 'ACTIVE',
            'service_type' => 'HALAL',
            'package_type' => 'REGULAR',
            'client_nominal' => 0,
            'payment_scheme' => 'FULL',
        ]);

        $admin = User::factory()->create();
        $this->assignAdmin($project, $admin);
        $this->createEntryStep($project);
        $documentType = DocumentType::create([
            'code' => 'NIB', 'name' => 'NIB', 'category' => 'CLIENT_REQUIREMENT',
            'is_required' => true, 'is_active' => true,
        ]);
        app(UploadDocumentAction::class)->execute(
            $project, $documentType, $admin,
            UploadedFile::fake()->create('nib.pdf', 100, 'application/pdf'),
        );

        $action = app(SaveSihalalCredentialAction::class);

        $email = 'test@sihalal.com';
        $password = 'secret123';

        $credential = $action->execute($project, $admin, $email, $password);

        $this->assertEquals($email, $credential->email_encrypted);
        $this->assertEquals($password, $credential->password_encrypted);

        // Verify raw DB value is encrypted
        $rawDb = DB::table('sihalal_credentials')->where('id', $credential->id)->first();
        $this->assertNotEquals($email, $rawDb->email_encrypted);
        $this->assertNotEquals($password, $rawDb->password_encrypted);
        $this->assertTrue(str_starts_with($rawDb->email_encrypted, 'eyJ')); // Laravel encrypted payload signature

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'ENTRY',
            'status' => EntryStatus::PREPARING_SJPH_MANUAL->value,
        ]);
    }

    public function test_documents_completed_after_credentials_trigger_entry_handover(): void
    {
        Event::fake([EntryHandoverCompleted::class]);
        Storage::fake('public');
        $project = Project::factory()->create(['status' => ProjectStatus::ACTIVE]);
        $admin = User::factory()->create();
        $this->assignAdmin($project, $admin);
        $this->createEntryStep($project);
        $documentType = DocumentType::create([
            'code' => 'NIB',
            'name' => 'Nomor Induk Berusaha',
            'category' => 'CLIENT_REQUIREMENT',
            'is_required' => true,
            'is_active' => true,
        ]);

        app(UploadDocumentAction::class)->execute(
            $project,
            $documentType,
            $admin,
            UploadedFile::fake()->create('nib.pdf', 100, 'application/pdf'),
        );
        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'ENTRY',
            'status' => EntryStatus::CREATING_SIHALAL_ACCOUNT->value,
        ]);

        $this->assertDatabaseMissing('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::SIHALAL_CREDENTIAL_ENTRY->value,
        ]);

        app(SaveSihalalCredentialAction::class)->execute(
            $project,
            $admin,
            'akun@sihalal.test',
            'rahasia',
        );

        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'ENTRY',
            'status' => EntryStatus::PREPARING_SJPH_MANUAL->value,
        ]);
        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::SIHALAL_ENTRY->value,
            'responsible_role' => 'Entry',
        ]);
        Event::assertDispatched(EntryHandoverCompleted::class);
    }

    private function assignAdmin(Project $project, User $user): void
    {
        $user->givePermissionTo(['Manage:ProjectDocuments', 'Manage:SihalalCredentials']);

        ProjectAssignment::create([
            'project_id' => $project->id, 'user_id' => $user->id,
            'assignment_role' => 'Admin Perusahaan', 'assigned_by' => $user->id,
            'assigned_at' => now(),
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::DOCUMENT_UPLOAD,
            'responsible_role' => 'Admin Perusahaan',
            'status' => TaskStatus::IN_PROGRESS,
            'assigned_to' => $user->id,
            'started_at' => now(),
        ]);
    }

    private function createEntryStep(Project $project): void
    {
        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'ENTRY_PROGRESS',
            'workflow_lane' => 'A',
            'track_code' => 'ENTRY',
            'status' => EntryStatus::WAITING_CLIENT_DOCUMENTS->value,
            'is_required' => true,
        ]);
    }
}
