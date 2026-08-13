<?php

namespace App\Observers;

use App\Domain\Invoices\Services\CreateActivationInvoiceService;
use App\Models\Lead;

class LeadObserver
{
    public function __construct(
        private readonly CreateActivationInvoiceService $createActivationInvoice,
    ) {}

    public function saved(Lead $lead): void
    {
        if (! $this->createActivationInvoice->isReadyForAutomaticCreation($lead)) {
            return;
        }

        $this->createActivationInvoice->execute($lead);
    }
}
