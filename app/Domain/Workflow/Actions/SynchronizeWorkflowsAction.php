<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Projects\Events\ProjectReadyForGovernmentInvoice;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\EntryStatus;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\WorkflowStep;
use Illuminate\Support\Facades\DB;

class SynchronizeWorkflowsAction
{
    /**
     * Check if both Workflow A and Workflow B are completed.
     * If they are, transition the project to WAITING_GOVERNMENT_INVOICE.
     */
    public function execute(Project $project): void
    {
        DB::transaction(function () use ($project) {
            // Lock project to prevent race conditions during synchronization
            $lockedProject = Project::where('id', $project->id)->lockForUpdate()->first();

            if (! $lockedProject || $lockedProject->status !== ProjectStatus::OPERATIONAL) {
                return;
            }

            // Lock the workflow steps to read the latest state
            $workflowSteps = WorkflowStep::where('project_id', $lockedProject->id)
                ->whereIn('track_code', ['ENTRY', 'COMPANION', 'AUDITOR'])
                ->lockForUpdate()
                ->get()
                ->keyBy('track_code');

            $entryStep = $workflowSteps->get('ENTRY');
            $companionStep = $workflowSteps->get('COMPANION');
            $auditorStep = $workflowSteps->get('AUDITOR');

            // Evaluate Workflow A completion
            $isWorkflowACompleted = $entryStep && $entryStep->status === EntryStatus::ENTRY_COMPLETED->value;

            // Evaluate Workflow B completion
            $isWorkflowBCompleted = $companionStep && $auditorStep &&
                $companionStep->status === CompanionStatus::ASSISTANCE_COMPLETED->value &&
                $auditorStep->status === AuditorStatus::AUDIT_REPORT_COMPLETED->value;

            if ($isWorkflowACompleted && $isWorkflowBCompleted) {
                $lockedProject->update([
                    'status' => ProjectStatus::WAITING_GOVERNMENT_INVOICE,
                ]);

                // Dispatch the event to trigger Phase 23
                DB::afterCommit(fn () => event(new ProjectReadyForGovernmentInvoice($lockedProject)));
            }
        });
    }
}
