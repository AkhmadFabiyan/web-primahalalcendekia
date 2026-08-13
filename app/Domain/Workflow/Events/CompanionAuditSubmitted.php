<?php

namespace App\Domain\Workflow\Events;

use App\Models\Project;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CompanionAuditSubmitted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly Project $project
    ) {}
}
