<?php

namespace Tests\Feature;

use App\Enums\ProjectStatus;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Filament\Resources\Projects\Schemas\ProjectInfolist;
use App\Models\Project;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Support\ClientMediaPathGenerator;
use Database\Seeders\RolePermissionSeeder;
use Filament\Schemas\Components\Tabs;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProjectActivityWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_and_child_activity_are_collected_in_project_history(): void
    {
        $project = Project::factory()->create();

        $task = Task::query()->create([
            'project_id' => $project->id,
            'responsible_role' => 'Entry',
            'task_type' => TaskType::DOCUMENT_UPLOAD,
            'title' => 'Lengkapi dokumen',
            'priority' => TaskPriority::MEDIUM,
            'status' => TaskStatus::TODO,
            'entered_at' => now(),
        ]);

        $task->update(['status' => TaskStatus::IN_PROGRESS]);
        $project->update(['status' => ProjectStatus::ACTIVE]);

        $activities = $project->activities()->get();

        $this->assertGreaterThanOrEqual(3, $activities->count());
        $this->assertTrue($activities->every(fn ($activity): bool => $activity->project_id === $project->id));
        $this->assertTrue($activities->every(fn ($activity): bool => str_starts_with($activity->log_code, 'LOG-')));
        $this->assertTrue($activities->contains(fn ($activity): bool => $activity->subject_type === Task::class));
    }

    public function test_client_detail_renders_profile_and_multiple_projects(): void
    {
        Role::findOrCreate('Super Admin', 'web');
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $firstProject = Project::factory()->create();
        $secondProject = Project::factory()->create(['client_id' => $firstProject->client_id]);

        $this->actingAs($user)
            ->get('/dashboard/clients/'.$firstProject->client_id)
            ->assertOk()
            ->assertSee('Informasi Klien');

        $this->assertCount(2, $firstProject->client->projects);
        $this->assertTrue($firstProject->client->projects->contains($secondProject));

        $workspace = ProjectInfolist::components();
        $this->assertCount(2, $workspace);
        $this->assertInstanceOf(Tabs::class, $workspace[1]);
    }

    public function test_project_activity_history_renders_as_a_compact_human_readable_table(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $project = Project::factory()->create();
        $project->update(['status' => ProjectStatus::ACTIVE]);

        Livewire::actingAs($user)
            ->test(ManageProjects::class)
            ->mountTableAction('view', $project)
            ->assertMountedActionModalSee([
                'Riwayat Aktivitas',
                'Tanggal',
                'Aktivitas',
                'Perubahan Status',
                'Dilakukan Oleh',
                'Project diperbarui',
            ]);
    }

    public function test_project_workspace_uses_six_clear_primary_sections(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $project = Project::factory()->create();

        Livewire::actingAs($user)
            ->test(ManageProjects::class)
            ->mountTableAction('view', $project)
            ->assertMountedActionModalSee([
                'Status Project',
                'Kemajuan Total',
                'PIC Aktif',
                'Ringkasan',
                'Proses',
                'Dokumen',
                'Operasional',
                'Keuangan',
                'Riwayat',
            ]);
    }

    public function test_client_project_workspace_exposes_a_read_only_project_file_browser(): void
    {
        Storage::fake('public');
        config()->set('media-library.disk_name', 'public');

        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $project = Project::factory()->create();

        $media = $project
            ->addMediaFromString('invoice negara')
            ->usingFileName('invoice-negara.pdf')
            ->toMediaCollection('lph-invoice');

        $projectRoot = ClientMediaPathGenerator::projectRoot($project);

        $this->assertStringStartsWith($projectRoot.'/invoices/lph-negara/', $media->getPathRelativeToRoot());
        Storage::disk('public')->assertExists($media->getPathRelativeToRoot());

        Livewire::actingAs($user)
            ->test(ManageProjects::class)
            ->mountTableAction('view', $project)
            ->assertMountedActionModalSee([
                'File Klien',
            ]);
    }
}
