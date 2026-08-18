<?php

namespace Tests\Feature;

use App\Domain\Documents\Actions\UploadDocumentAction;
use App\Enums\DocumentStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Client;
use App\Models\DocumentType;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadDocumentActionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_upload_document_creates_new_document_and_media(): void
    {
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
            'project_name' => 'Test Project',
            'status' => 'ACTIVE',
            'service_type' => 'HALAL',
            'package_type' => 'REGULAR',
            'client_nominal' => 0,
            'payment_scheme' => 'FULL',
        ]);

        $documentType = DocumentType::create([
            'code' => 'NIB',
            'name' => 'NIB',
            'category' => 'Legal',
            'is_required' => true,
        ]);

        $uploader = User::factory()->create();
        $this->assignAdmin($project, $uploader);

        $action = app(UploadDocumentAction::class);

        $file = UploadedFile::fake()->create('nib.pdf', 100);

        $document = $action->execute($project, $documentType, $uploader, $file, false);

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'project_id' => $project->id,
            'document_type_id' => $documentType->id,
            'version' => 1,
            'is_client_visible' => false,
            'uploaded_by' => $uploader->id,
            'status' => DocumentStatus::UPLOADED,
        ]);

        $this->assertCount(1, $document->getMedia('document-file'));
        $this->assertEquals('nib.pdf', $document->getFirstMedia('document-file')->file_name);
    }

    public function test_uploading_same_document_type_creates_new_version(): void
    {
        $client = Client::create([
            'business_id' => 'PHC-HAL-2024-0002',
            'company_name' => 'Test Client 2',
            'company_type' => 'PT',
            'business_sector' => 'Food',
            'address' => 'Test',
            'city' => 'Test',
            'province' => 'Test',
            'postal_code' => '123',
            'pic_name' => 'Test',
            'pic_phone' => '123',
            'pic_email' => 'client2@test.com',
            'client_type' => 'DIRECT',
        ]);

        $project = Project::create([
            'client_id' => $client->id,
            'project_name' => 'Test Project 2',
            'status' => 'ACTIVE',
            'service_type' => 'HALAL',
            'package_type' => 'REGULAR',
            'client_nominal' => 0,
            'payment_scheme' => 'FULL',
        ]);

        $documentType = DocumentType::create([
            'code' => 'KTP.M',
            'name' => 'KTP',
            'category' => 'Legal',
            'is_required' => true,
        ]);

        $uploader = User::factory()->create();
        $this->assignAdmin($project, $uploader);
        $action = app(UploadDocumentAction::class);

        // First upload
        $file1 = UploadedFile::fake()->create('ktp1.jpg', 100);
        $document1 = $action->execute($project, $documentType, $uploader, $file1);

        $this->assertEquals(1, $document1->version);
        $this->assertEquals(DocumentStatus::UPLOADED, $document1->status);

        // Second upload
        $file2 = UploadedFile::fake()->create('ktp2.jpg', 200);
        $document2 = $action->execute($project, $documentType, $uploader, $file2);

        $document1->refresh();

        $this->assertEquals(DocumentStatus::REPLACED, $document1->status);

        $this->assertEquals(2, $document2->version);
        $this->assertEquals(DocumentStatus::UPLOADED, $document2->status);

        // Check Media
        $this->assertEquals('ktp1.jpg', $document1->getFirstMedia('document-file')->file_name);
        $this->assertEquals('ktp2.jpg', $document2->getFirstMedia('document-file')->file_name);
    }

    public function test_one_document_version_can_store_multiple_files(): void
    {
        $project = Project::factory()->create(['status' => 'ACTIVE']);
        $documentType = DocumentType::create([
            'code' => 'BAHAN',
            'name' => 'Daftar Bahan',
            'category' => 'CLIENT_REQUIREMENT',
            'is_required' => true,
        ]);
        $uploader = User::factory()->create();
        $this->assignAdmin($project, $uploader);

        $document = app(UploadDocumentAction::class)->execute(
            $project,
            $documentType,
            $uploader,
            [
                UploadedFile::fake()->create('bahan-1.pdf', 100),
                UploadedFile::fake()->create('bahan-2.pdf', 100),
            ],
        );

        $this->assertSame(1, $document->version);
        $this->assertCount(2, $document->getMedia('document-file'));
        $this->assertSame(
            ['bahan-1.pdf', 'bahan-2.pdf'],
            $document->getMedia('document-file')->pluck('file_name')->all(),
        );
    }

    public function test_document_cannot_be_uploaded_before_process_is_started(): void
    {
        $project = Project::factory()->create(['status' => 'ACTIVE']);
        $documentType = DocumentType::create([
            'code' => 'NIB',
            'name' => 'Nomor Induk Berusaha',
            'category' => 'CLIENT_REQUIREMENT',
            'is_required' => true,
        ]);
        $uploader = User::factory()->create();
        $this->assignAdmin($project, $uploader);
        Task::query()
            ->where('project_id', $project->id)
            ->where('task_type', TaskType::DOCUMENT_UPLOAD->value)
            ->update([
                'status' => TaskStatus::TODO->value,
                'assigned_to' => null,
                'started_at' => null,
            ]);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Mulai Proses dokumen terlebih dahulu');

        app(UploadDocumentAction::class)->execute(
            $project,
            $documentType,
            $uploader,
            UploadedFile::fake()->create('nib.pdf', 100, 'application/pdf'),
        );
    }

    private function assignAdmin(Project $project, User $user): void
    {
        $user->givePermissionTo('Manage:ProjectDocuments');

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
}
