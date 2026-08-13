<?php

namespace Tests\Feature;

use App\Domain\Projects\Events\ProjectReadyForGovernmentInvoice;
use App\Domain\Workflow\Actions\SynchronizeWorkflowsAction;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\EntryStatus;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\WorkflowStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class SynchronizeWorkflowsActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_transitions_to_waiting_invoice_when_both_workflows_completed()
    {
        Event::fake([ProjectReadyForGovernmentInvoice::class]);

        $project = Project::factory()->create([
            'status' => ProjectStatus::OPERATIONAL,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'ENTRY_PROGRESS',
            'workflow_lane' => 'A',
            'track_code' => 'ENTRY',
            'status' => EntryStatus::ENTRY_COMPLETED->value,
            'is_required' => true,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'COMPANION_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::ASSISTANCE_COMPLETED->value,
            'is_required' => true,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::AUDIT_REPORT_COMPLETED->value,
            'is_required' => true,
        ]);

        app(SynchronizeWorkflowsAction::class)->execute($project);

        $this->assertEquals(ProjectStatus::WAITING_GOVERNMENT_INVOICE, $project->fresh()->status);
        Event::assertDispatched(ProjectReadyForGovernmentInvoice::class);
    }

    public function test_it_does_not_transition_when_workflow_a_is_not_completed()
    {
        Event::fake([ProjectReadyForGovernmentInvoice::class]);

        $project = Project::factory()->create([
            'status' => ProjectStatus::OPERATIONAL,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'ENTRY_PROGRESS',
            'workflow_lane' => 'A',
            'track_code' => 'ENTRY',
            'status' => EntryStatus::DOCUMENT_REVISION->value,
            'is_required' => true,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'COMPANION_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::ASSISTANCE_COMPLETED->value,
            'is_required' => true,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::AUDIT_REPORT_COMPLETED->value,
            'is_required' => true,
        ]);

        app(SynchronizeWorkflowsAction::class)->execute($project);

        $this->assertEquals(ProjectStatus::OPERATIONAL, $project->fresh()->status);
        Event::assertNotDispatched(ProjectReadyForGovernmentInvoice::class);
    }

    public function test_it_does_not_transition_when_workflow_b_companion_is_not_completed()
    {
        Event::fake([ProjectReadyForGovernmentInvoice::class]);

        $project = Project::factory()->create([
            'status' => ProjectStatus::OPERATIONAL,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'ENTRY_PROGRESS',
            'workflow_lane' => 'A',
            'track_code' => 'ENTRY',
            'status' => EntryStatus::ENTRY_COMPLETED->value,
            'is_required' => true,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'COMPANION_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::AUDIT_IN_PROGRESS->value,
            'is_required' => true,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::AUDIT_REPORT_COMPLETED->value,
            'is_required' => true,
        ]);

        app(SynchronizeWorkflowsAction::class)->execute($project);

        $this->assertEquals(ProjectStatus::OPERATIONAL, $project->fresh()->status);
        Event::assertNotDispatched(ProjectReadyForGovernmentInvoice::class);
    }

    public function test_it_does_not_transition_when_workflow_b_auditor_is_not_completed()
    {
        Event::fake([ProjectReadyForGovernmentInvoice::class]);

        $project = Project::factory()->create([
            'status' => ProjectStatus::OPERATIONAL,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'ENTRY_PROGRESS',
            'workflow_lane' => 'A',
            'track_code' => 'ENTRY',
            'status' => EntryStatus::ENTRY_COMPLETED->value,
            'is_required' => true,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'COMPANION_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'COMPANION',
            'status' => CompanionStatus::ASSISTANCE_COMPLETED->value,
            'is_required' => true,
        ]);

        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::CORRECTION_ACCEPTED->value,
            'is_required' => true,
        ]);

        app(SynchronizeWorkflowsAction::class)->execute($project);

        $this->assertEquals(ProjectStatus::OPERATIONAL, $project->fresh()->status);
        Event::assertNotDispatched(ProjectReadyForGovernmentInvoice::class);
    }
}
