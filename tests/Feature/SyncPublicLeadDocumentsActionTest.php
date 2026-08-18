<?php

namespace Tests\Feature;

use App\Domain\Documents\Actions\SyncPublicLeadDocumentsAction;
use App\Domain\Documents\Actions\UploadDocumentAction;
use App\Enums\ClientType;
use App\Enums\DocumentStatus;
use App\Enums\LeadStatus;
use App\Enums\PackageType;
use App\Enums\PaymentScheme;
use App\Enums\ProjectStatus;
use App\Enums\ServiceType;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\DocumentType;
use App\Models\Lead;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SyncPublicLeadDocumentsActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_form_files_fill_project_documents_and_remain_versioned_on_reupload(): void
    {
        Storage::fake('public');

        $actor = User::factory()->create();
        $lead = Lead::query()->create([
            'company_name' => 'Usaha Formulir Publik',
            'pic_name' => 'PIC Klien',
            'pic_phone' => '081234567890',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 10_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'marketing_id' => $actor->id,
            'status' => LeadStatus::DRAFT,
        ]);
        $project = Project::factory()->create(['status' => ProjectStatus::ACTIVE]);

        $nibType = $this->documentType('NIB', 'Nomor Induk Berusaha', true, 1);
        $this->documentType('KTP.M', 'KTP Mitra', true, 2);
        $this->documentType('KTP.P', 'KTP Penanggung Jawab', true, 3);
        $this->documentType('PHOTO.PENYELIA', 'Pas Foto Penyelia', false, 13);

        $lead->addMedia(UploadedFile::fake()->create('nib-form.pdf', 100, 'application/pdf'))->toMediaCollection('nib');
        $lead->addMedia(UploadedFile::fake()->create('nib-lampiran.pdf', 100, 'application/pdf'))->toMediaCollection('nib');
        $lead->addMedia(UploadedFile::fake()->image('ktp-mitra.jpg'))->toMediaCollection('owner_ktp');
        $lead->addMedia(UploadedFile::fake()->image('ktp-penyelia.jpg'))->toMediaCollection('penyelia_ktp');
        $lead->addMedia(UploadedFile::fake()->image('foto-penyelia.jpg'))->toMediaCollection('penyelia_photo');

        $lead->refresh();
        $this->assertStringStartsWith(
            "clients/{$lead->reserved_client_id}/projects/incoming-{$lead->lead_number}/documents/NIB/",
            $lead->getFirstMedia('nib')->getPathRelativeToRoot(),
        );

        $action = app(SyncPublicLeadDocumentsAction::class);
        $action->execute($lead, $project, $actor);
        $action->execute($lead, $project, $actor);

        $this->assertCount(4, $project->documents()->get());
        $this->assertSame('COMPLETE', $project->getDocumentModuleStatus());

        $publicNib = $project->documents()->where('document_type_id', $nibType->id)->firstOrFail();
        $this->assertSame(1, $publicNib->version);
        $this->assertSame(DocumentStatus::UPLOADED, $publicNib->status);
        $this->assertCount(2, $publicNib->getMedia('document-file'));
        $this->assertNotNull($publicNib->uploaded_at);
        $this->assertSame('PUBLIC_FORM', $publicNib->getFirstMedia('document-file')->getCustomProperty('source'));
        $this->assertStringStartsWith(
            'clients/'.$project->client->business_id.'/projects/'.str_replace('/', '-', $project->project_number).'/documents/NIB/versions/v1/',
            $publicNib->getFirstMedia('document-file')->getPathRelativeToRoot(),
        );

        ProjectAssignment::create([
            'project_id' => $project->id,
            'user_id' => $actor->id,
            'assignment_role' => 'Admin Perusahaan',
            'assigned_by' => $actor->id,
            'assigned_at' => now(),
        ]);
        $actor->givePermissionTo('Manage:ProjectDocuments');
        Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::DOCUMENT_UPLOAD,
            'responsible_role' => 'Admin Perusahaan',
            'status' => TaskStatus::IN_PROGRESS,
            'assigned_to' => $actor->id,
            'started_at' => now(),
        ]);

        $revision = app(UploadDocumentAction::class)->execute(
            $project,
            $nibType,
            $actor,
            UploadedFile::fake()->create('nib-revisi.pdf', 120, 'application/pdf'),
        );

        $this->assertSame(2, $revision->version);
        $this->assertSame(DocumentStatus::REPLACED, $publicNib->fresh()->status);
        $this->assertSame('nib-form.pdf', $publicNib->getFirstMedia('document-file')->file_name);
        $this->assertSame('nib-revisi.pdf', $revision->getFirstMedia('document-file')->file_name);
        $this->assertStringStartsWith(
            'clients/'.$project->client->business_id.'/projects/'.str_replace('/', '-', $project->project_number).'/documents/NIB/versions/v2/',
            $revision->getFirstMedia('document-file')->getPathRelativeToRoot(),
        );
    }

    private function documentType(string $code, string $name, bool $required, int $sortOrder): DocumentType
    {
        return DocumentType::query()->updateOrCreate(
            ['code' => $code],
            [
                'name' => $name,
                'category' => 'CLIENT_REQUIREMENT',
                'is_required' => $required,
                'sort_order' => $sortOrder,
                'is_active' => true,
            ],
        );
    }
}
