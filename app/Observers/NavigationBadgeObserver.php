<?php

namespace App\Observers;

use App\Events\NavigationBadgesChanged;
use App\Models\AuditFinding;
use App\Models\AuditSchedule;
use App\Models\Certificate;
use App\Models\Client;
use App\Models\Document;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\WorkflowStep;
use Illuminate\Database\Eloquent\Model;

class NavigationBadgeObserver
{
    public bool $afterCommit = true;

    public function created(Model $model): void
    {
        NavigationBadgesChanged::dispatch();
    }

    public function updated(Model $model): void
    {
        if (array_intersect(array_keys($model->getChanges()), $this->watchedFields($model)) === []) {
            return;
        }

        NavigationBadgesChanged::dispatch();
    }

    public function deleted(Model $model): void
    {
        NavigationBadgesChanged::dispatch();
    }

    public function restored(Model $model): void
    {
        NavigationBadgesChanged::dispatch();
    }

    /** @return array<int, string> */
    private function watchedFields(Model $model): array
    {
        return match (true) {
            $model instanceof Lead => ['status', 'marketing_id'],
            $model instanceof Invoice => ['status', 'audience', 'lead_id', 'project_id'],
            $model instanceof Task => ['status', 'task_type', 'project_id', 'assigned_to'],
            $model instanceof Project => ['status'],
            $model instanceof ProjectAssignment => ['project_id', 'user_id', 'assignment_role', 'ended_at'],
            $model instanceof WorkflowStep => ['status', 'started_at', 'completed_at', 'last_changed_by'],
            $model instanceof AuditSchedule => ['scheduled_at', 'audit_method', 'location', 'is_current'],
            $model instanceof AuditFinding => ['status', 'severity', 'due_date', 'resolved_at'],
            $model instanceof Payment => ['status', 'amount', 'payment_date', 'verified_at'],
            $model instanceof Document => ['status', 'version', 'is_client_visible', 'uploaded_at'],
            $model instanceof Certificate => ['certificate_number', 'issued_at', 'valid_until'],
            $model instanceof Client => ['company_name', 'client_type'],
            default => [],
        };
    }
}
