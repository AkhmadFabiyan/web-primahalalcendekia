<?php

namespace App\Domain\Workflow\Actions;

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FinishAuditAssistanceAction
{
    public function __construct(
        private readonly CompleteAuditAssistanceAction $completeAuditAssistance,
        private readonly SubmitAuditResultAction $submitAuditResult,
    ) {}

    public function execute(Project $project, User $actor): void
    {
        DB::transaction(function () use ($project, $actor): void {
            $this->completeAuditAssistance->execute($project, $actor);
            $this->submitAuditResult->execute($project, $actor);
        });
    }
}
