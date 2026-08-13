<?php

namespace App\Http\Controllers;

use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Gate;

class InvoicePrintController extends Controller
{
    public function __invoke(Invoice $invoice)
    {
        Gate::authorize('view', $invoice);

        abort_unless(in_array($invoice->audience, [InvoiceAudience::CLIENT, InvoiceAudience::PARTNER], true), 404);
        abort_unless(in_array($invoice->status, [InvoiceStatus::PUBLISHED, InvoiceStatus::PARTIAL, InvoiceStatus::PAID], true), 404);

        $invoice->loadMissing(['lead', 'project.client']);

        $pdf = Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
        ]);

        return $pdf->download(str_replace('/', '-', $invoice->invoice_number).'.pdf');
    }
}
