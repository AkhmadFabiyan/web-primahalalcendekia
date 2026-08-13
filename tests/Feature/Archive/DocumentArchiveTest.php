<?php

namespace Tests\Feature\Archive;

use App\Enums\DocumentStatus;
use App\Filament\Resources\Projects\Schemas\ProjectInfolist;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DocumentArchiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_workspace_exposes_project_documents(): void
    {
        [, $project, $document] = $this->projectWithDocument();

        $this->assertTrue($project->documents->contains($document));
        $this->assertNotEmpty(ProjectInfolist::components());
    }

    public function test_document_file_is_stored_in_the_media_library_collection(): void
    {
        [, , $document] = $this->projectWithDocument();

        $document->addMedia(UploadedFile::fake()->create('nib.pdf', 100, 'application/pdf'))
            ->toMediaCollection('document-file');

        $this->assertTrue($document->hasMedia('document-file'));
        $this->assertDatabaseCount('media', 1);
    }

    private function projectWithDocument(): array
    {
        Role::findOrCreate('Super Admin');
        $admin = User::factory()->create();
        $admin->assignRole('Super Admin');
        $project = Project::factory()->create();
        $documentType = DocumentType::create([
            'name' => 'NIB',
            'code' => 'NIB',
            'category' => 'CLIENT_REQUIREMENT',
            'is_required' => true,
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $document = Document::create([
            'project_id' => $project->id,
            'document_type_id' => $documentType->id,
            'version' => 1,
            'is_client_visible' => false,
            'uploaded_by' => $admin->id,
            'uploaded_at' => now(),
            'status' => DocumentStatus::UPLOADED,
        ]);

        return [$admin, $project, $document];
    }
}
