<?php

namespace Tests\Feature\Projects;

use App\Enums\ProjectStatus;
use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProjectCancellationTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_worklist_exposes_no_edit_or_delete_actions(): void
    {
        $admin = $this->superAdmin();
        $project = Project::factory()->create();

        Livewire::actingAs($admin)
            ->test(ManageProjects::class)
            ->assertTableActionExists('view')
            ->assertTableActionDoesNotExist('edit')
            ->assertTableActionDoesNotExist('delete');
    }

    public function test_terminal_projects_remain_available_read_only(): void
    {
        $admin = $this->superAdmin();

        foreach ([ProjectStatus::COMPLETED, ProjectStatus::CANCELLED] as $status) {
            $project = Project::factory()->create(['status' => $status]);

            Livewire::actingAs($admin)
                ->test(ManageProjects::class)
                ->callTableAction('view', $project)
                ->assertSee($project->project_number)
                ->assertHasNoTableActionErrors();
        }
    }

    private function superAdmin(): User
    {
        Role::findOrCreate('Super Admin');
        $admin = User::factory()->create();
        $admin->assignRole('Super Admin');

        return $admin;
    }
}
