<?php

namespace App\Domain\Workflow\Events;

use App\Models\Project;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EntryHandoverCompleted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Project $project;

    public User $actor;

    /**
     * Create a new event instance.
     */
    public function __construct(Project $project, User $actor)
    {
        $this->project = $project;
        $this->actor = $actor;
    }
}
