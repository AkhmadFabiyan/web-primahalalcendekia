<?php

namespace App\Domain\Projects\Listeners;

use App\Domain\Projects\Actions\ActivateProjectAction;
use App\Enums\ClientType;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Events\PaymentVerified;
use App\Models\Invoice;

class ActivateProjectOnPaymentVerified
{
    /**
     * Handle the event.
     */
    public function handle(PaymentVerified $event): void
    {
        return; // Deprecated: Activation is now handled atomically inside ApproveTermPaymentService
        $invoice = $event->invoice;
        $project = $invoice->project;
        $client = $project->client;

        // We only care about activation invoices
        if ($invoice->invoice_type !== InvoiceType::ACTIVATION) {
            return;
        }

        if ($client->client_type === ClientType::DIRECT) {
            // Direct client: Activates immediately when payment is verified
            app(ActivateProjectAction::class)->execute($project);
        } elseif ($client->client_type === ClientType::PARTNER) {
            // Partner client: Requires ALL activation invoices in the billing group to be PAID
            $billingGroupId = $invoice->billing_group_id;

            if (! $billingGroupId) {
                return;
            }

            $activationInvoices = Invoice::where('billing_group_id', $billingGroupId)
                ->where('invoice_type', $invoice->invoice_type)
                ->get();

            $allPaid = $activationInvoices->every(fn ($inv) => $inv->status === InvoiceStatus::PAID);

            if ($allPaid) {
                app(ActivateProjectAction::class)->execute($project);
            }
        }
    }
}
