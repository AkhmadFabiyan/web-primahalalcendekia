<?php

namespace Tests\Feature\Audit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Project;
use App\Models\Client;
use App\Models\User;
use Spatie\Activitylog\Models\Activity;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_log_created_on_model_update(): void
    {
        $client = Client::factory()->create();
        $project = Project::factory()->create(['client_id' => $client->id, 'status' => \App\Enums\ProjectStatus::WAITING_ACTIVATION]);

        $project->update(['status' => \App\Enums\ProjectStatus::ACTIVE]);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'project',
            'subject_type' => Project::class,
            'subject_id' => $project->id,
            'event' => 'updated'
        ]);
    }

    public function test_login_event_is_logged(): void
    {
        $user = User::factory()->create();
        
        \Illuminate\Support\Facades\Auth::login($user);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'auth',
            'event' => 'login',
            'causer_id' => $user->id,
            'causer_type' => User::class,
        ]);
    }
}
