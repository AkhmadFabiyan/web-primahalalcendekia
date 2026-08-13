<?php

namespace App\Domain\Invoices\Services;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class PublishInvoiceService
{
    public function execute(Invoice $invoice): Invoice
    {
        return DB::transaction(function () use ($invoice) {
            $lockedInvoice = Invoice::query()->lockForUpdate()->findOrFail($invoice->id);

            if ($lockedInvoice->status !== InvoiceStatus::DRAFT) {
                throw new \Exception('Only DRAFT invoices can be published.');
            }

            $lockedInvoice->update([
                'status' => InvoiceStatus::PUBLISHED,
                'published_at' => now(),
            ]);

            return $lockedInvoice;
        });
    }
}
