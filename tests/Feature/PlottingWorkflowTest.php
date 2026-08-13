<?php

namespace Tests\Feature;

use App\Domain\Tasks\Actions\StartTaskAction;
use App\Domain\Workflow\Actions\ReviewEntryAction;
use App\Domain\Workflow\Actions\UpdateEntryProgressAction;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\DocumentStatus;
use App\Enums\EntryStatus;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Filament\Resources\Plottings\PlottingResource;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Project;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlottingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_plotting_table_exposes_material_and_menu_documents_directly(): void
    {
        $columns = collect(PlottingResource::extraColumns())->keyBy(fn ($column): string => $column->getName());

        $this->assertNull($columns->get('menus_count'));
        $this->assertNull($columns->get('materials_count'));
        $this->assertSame('view_menu_document', $columns->get('menu_document')?->getAction()?->getName());
        $this->assertSame('view_material_document', $columns->get('bahan_document')?->getAction()?->getName());
    }

    public function test_entry_plotting_flows_to_spv_approval(): void
    {
        Role::findOrCreate('Entry', 'web');
        Role::findOrCreate('SPV Entry', 'web');
        $entry = User::factory()->create();
        $entry->assignRole('Entry');
        $spv = User::factory()->create();
        $spv->assignRole('SPV Entry');
        $project = Project::factory()->create(['status' => 'ACTIVE']);
        WorkflowStep::create([
            'project_id' => $project->id, 'step_code' => 'ENTRY_PROGRESS', 'workflow_lane' => 'A',
            'track_code' => 'ENTRY', 'status' => EntryStatus::PREPARING_SJPH_MANUAL->value, 'is_required' => true,
        ]);
        WorkflowStep::create([
            'project_id' => $project->id, 'step_code' => 'COMPANION_PROGRESS', 'workflow_lane' => 'B',
            'track_code' => 'COMPANION', 'status' => CompanionStatus::COMPANION_NOT_PROCESSED->value, 'is_required' => true,
        ]);
        WorkflowStep::create([
            'project_id' => $project->id, 'step_code' => 'AUDITOR_PROGRESS', 'workflow_lane' => 'B',
            'track_code' => 'AUDITOR', 'status' => AuditorStatus::AUDITOR_NOT_PROCESSED->value, 'is_required' => true,
        ]);
        $task = Task::create([
            'project_id' => $project->id, 'responsible_role' => 'Entry', 'task_type' => TaskType::SIHALAL_ENTRY,
            'title' => 'Isi Plotting', 'priority' => TaskPriority::HIGH, 'status' => TaskStatus::TODO, 'entered_at' => now(),
        ]);
        app(StartTaskAction::class)->execute($task, $entry);

        foreach (['BAHAN' => 'Daftar Bahan', 'MENU' => 'Daftar Menu / Produk'] as $code => $name) {
            $documentType = DocumentType::create([
                'code' => $code,
                'name' => $name,
                'category' => 'CLIENT_REQUIREMENT',
                'is_required' => true,
                'is_active' => true,
                'sort_order' => $code === 'BAHAN' ? 7 : 8,
            ]);
            Document::create([
                'project_id' => $project->id,
                'document_type_id' => $documentType->id,
                'version' => 1,
                'is_client_visible' => false,
                'uploaded_by' => $entry->id,
                'uploaded_at' => now(),
                'status' => DocumentStatus::UPLOADED,
            ]);
        }

        $this->assertCount(2, $project->documents);
        $this->assertSame(EntryStatus::PREPARING_SJPH_MANUAL->value, WorkflowStep::where('project_id', $project->id)->where('track_code', 'ENTRY')->value('status'));
        $this->actingAs($entry)
            ->get('/dashboard/plotting')
            ->assertOk()
            ->assertSee('Dokumen Menu')
            ->assertSee('Dokumen Bahan')
            ->assertSee('Lihat Dokumen');

        app(UpdateEntryProgressAction::class)->execute(
            $project,
            $entry,
            EntryStatus::INPUTTING_MATERIALS_PRODUCTS,
            'Manual SJPH selesai; lanjut input eksternal.',
        );
        app(UpdateEntryProgressAction::class)->execute($project, $entry, EntryStatus::SUBMITTED_TO_LPH);
        $this->assertDatabaseHas('workflow_histories', [
            'project_id' => $project->id,
            'from_status' => EntryStatus::PREPARING_SJPH_MANUAL->value,
            'to_status' => EntryStatus::INPUTTING_MATERIALS_PRODUCTS->value,
        ]);
        $this->assertDatabaseHas('workflow_histories', [
            'project_id' => $project->id,
            'from_status' => EntryStatus::INPUTTING_MATERIALS_PRODUCTS->value,
            'to_status' => EntryStatus::SUBMITTED_TO_LPH->value,
        ]);
        $spvTask = Task::query()->where('project_id', $project->id)->where('task_type', TaskType::SPV_ENTRY_REVIEW)->firstOrFail();
        app(StartTaskAction::class)->execute($spvTask, $spv);
        app(ReviewEntryAction::class)->execute($spvTask, $spv, true);

        $this->assertSame(EntryStatus::ENTRY_COMPLETED->value, WorkflowStep::where('project_id', $project->id)->where('track_code', 'ENTRY')->value('status'));
        $this->assertSame(TaskStatus::COMPLETED, $spvTask->fresh()->status);
        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::AUDIT_SCHEDULING->value,
            'status' => TaskStatus::TODO->value,
        ]);
    }
}
