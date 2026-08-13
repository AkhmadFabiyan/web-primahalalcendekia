<?php

namespace Tests\Feature;

use App\Domain\Projects\Actions\ActivateProjectAction;
use App\Domain\Projects\Events\ProjectActivated;
use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ProjectActivationTest extends TestCase
{
    use RefreshDatabase;

    public function test_waiting_project_is_activated_once(): void
    {
        Event::fake([ProjectActivated::class]);
        $project = Project::factory()->create(['status' => ProjectStatus::WAITING_ACTIVATION]);

        app(ActivateProjectAction::class)->execute($project);

        $activated = $project->fresh();
        $this->assertSame(ProjectStatus::ACTIVE, $activated->status);
        $this->assertNotNull($activated->activated_at);
        Event::assertDispatchedTimes(ProjectActivated::class, 1);

        $activatedAt = $activated->activated_at;
        $this->travel(1)->day();
        app(ActivateProjectAction::class)->execute($activated);

        $this->assertSame($activatedAt->timestamp, $project->fresh()->activated_at->timestamp);
        Event::assertDispatchedTimes(ProjectActivated::class, 1);
    }

    public function test_project_outside_waiting_activation_is_not_changed(): void
    {
        Event::fake([ProjectActivated::class]);
        $project = Project::factory()->create(['status' => ProjectStatus::OPERATIONAL]);

        app(ActivateProjectAction::class)->execute($project);

        $this->assertSame(ProjectStatus::OPERATIONAL, $project->fresh()->status);
        $this->assertNull($project->fresh()->activated_at);
        Event::assertNotDispatched(ProjectActivated::class);
    }
}
