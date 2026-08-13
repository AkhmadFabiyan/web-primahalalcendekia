<?php

namespace App\Domain\Projects\Actions;

use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class EvaluateProjectCompletionAction
{
    public function execute(Project $project): void
    {
        DB::transaction(function () use ($project) {
            $lockedProject = Project::query()->with('client')->lockForUpdate()->findOrFail($project->id);

            if (! $lockedProject->certificate()->exists()) {
                return;
            }

            $clientCommercialInvoices = $lockedProject->invoices()
                ->whereIn('invoice_type', [
                    InvoiceType::ACTIVATION->value,
                    InvoiceType::INSTALLMENT->value,
                    InvoiceType::SETTLEMENT->value,
                ])
                ->where('audience', InvoiceAudience::CLIENT->value);

            $expectedCommercialInvoices = $lockedProject->installment_count;

            $hasCompleteCommercialSchedule = (clone $clientCommercialInvoices)->count() >= $expectedCommercialInvoices;
            $hasOutstandingInvoice = $lockedProject->invoices()
                ->whereIn('audience', [
                    InvoiceAudience::CLIENT->value,
                    InvoiceAudience::GOVERNMENT->value,
                ])
                ->where('status', '!=', InvoiceStatus::CANCELLED->value)
                ->where('status', '!=', InvoiceStatus::PAID->value)
                ->exists();

            if ($hasCompleteCommercialSchedule && ! $hasOutstandingInvoice) {
                $lockedProject->update([
                    'status' => ProjectStatus::COMPLETED->value,
                    'completed_at' => now(),
                ]);

                return;
            }

            $lockedProject->update([
                'status' => ProjectStatus::WAITING_SETTLEMENT->value,
                'completed_at' => null,
            ]);
        });
    }
}
