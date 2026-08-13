<?php

namespace App\Domain\Workflow\Events;

use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GovernmentInvoiceRecorded
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly Project $project,
        public readonly Invoice $invoice
    ) {}
}
