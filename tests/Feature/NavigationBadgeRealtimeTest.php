<?php

namespace Tests\Feature;

use App\Enums\EntryStatus;
use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Events\NavigationBadgesChanged;
use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use App\Filament\Pages\Dashboard;
use App\Filament\Resources\AuditFindings\Pages\ListAuditFindings;
use App\Filament\Resources\AuditSchedulings\Pages\ListAuditSchedulings;
use App\Filament\Resources\DocumentSihalals\Pages\ListDocumentSihalals;
use App\Filament\Resources\Invoices\Pages\ListInvoices;
use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Filament\Resources\Plottings\Pages\ListPlottings;
use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use App\Observers\NavigationBadgeObserver;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;
use Tests\TestCase;

class NavigationBadgeRealtimeTest extends TestCase
{
    use RefreshDatabase;

    public function test_badge_snapshot_requires_authentication(): void
    {
        $this->getJson(route('navigation-badges.snapshot'))
            ->assertRedirect('/dashboard/login');
    }

    public function test_badge_snapshot_returns_all_accessible_counts_in_one_response(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $project = Project::factory()->create(['status' => ProjectStatus::ACTIVE]);
        Task::factory()->create([
            'project_id' => $project->id,
            'status' => TaskStatus::TODO,
        ]);

        $this->actingAs($user)
            ->getJson(route('navigation-badges.snapshot'))
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertJsonPath('badges./dashboard/leads', 0)
            ->assertJsonPath('badges./dashboard/invoices', 0)
            ->assertJsonPath('badges./dashboard/document-sihalal', 1)
            ->assertJsonPath('badges./dashboard/plotting', 0)
            ->assertJsonPath('badges./dashboard/audit-scheduling', 0)
            ->assertJsonPath('badges./dashboard/audit-findings', 0);
    }

    public function test_observer_broadcasts_only_when_a_badge_dependency_changes(): void
    {
        $observer = new NavigationBadgeObserver;
        $task = Task::factory()->make(['status' => TaskStatus::TODO]);
        Event::fake([NavigationBadgesChanged::class]);

        $task->syncOriginal();
        $task->title = 'Label tampilan diperbarui';
        $task->syncChanges();
        $observer->updated($task);
        Event::assertNotDispatched(NavigationBadgesChanged::class);

        $task->syncOriginal();
        $task->status = TaskStatus::IN_PROGRESS;
        $task->syncChanges();
        $observer->updated($task);
        Event::assertDispatchedTimes(NavigationBadgesChanged::class, 1);
    }

    public function test_workflow_progress_change_broadcasts_realtime_invalidation(): void
    {
        $observer = new NavigationBadgeObserver;
        $step = new WorkflowStep([
            'status' => EntryStatus::WAITING_CLIENT_DOCUMENTS->value,
        ]);
        Event::fake([NavigationBadgesChanged::class]);

        $step->syncOriginal();
        $step->status = EntryStatus::DOCUMENTS_INCOMPLETE->value;
        $step->syncChanges();
        $observer->updated($step);

        Event::assertDispatchedTimes(NavigationBadgesChanged::class, 1);
    }

    public function test_visible_progress_surfaces_listen_for_one_realtime_event(): void
    {
        foreach ([
            Dashboard::class,
            ManageProjects::class,
            ListLeads::class,
            ListInvoices::class,
            ListDocumentSihalals::class,
            ListPlottings::class,
            ListAuditSchedulings::class,
            ListAuditFindings::class,
        ] as $component) {
            $this->assertContains(
                RefreshesOnRealtimeDataChange::class,
                class_uses_recursive($component),
                $component.' belum terhubung ke sinkronisasi realtime.',
            );
        }
    }

    public function test_realtime_client_dispatches_livewire_refresh_without_widget_polling(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $script = view('filament.navigation-badge-realtime')->render();

        $this->assertStringContainsString("Livewire?.dispatch('phc-realtime-data-changed')", $script);
        $this->assertStringNotContainsString('wire:poll', $script);
    }

    public function test_dashboard_accepts_realtime_refresh_event(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->dispatch('phc-realtime-data-changed')
            ->assertStatus(200);
    }
}
