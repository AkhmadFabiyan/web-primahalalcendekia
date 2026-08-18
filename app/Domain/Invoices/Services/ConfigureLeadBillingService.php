<?php

namespace App\Domain\Invoices\Services;

use App\Domain\Invoices\Support\FinanceAuthorization;
use App\Enums\ClientType;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\LeadStatus;
use App\Enums\PaymentScheme;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ConfigureLeadBillingService
{
    public function __construct(
        private readonly CreateActivationInvoiceService $createActivationInvoice,
    ) {}

    public function execute(
        Lead $lead,
        User $actor,
        float $clientNominal,
        ?float $partnerNominal,
        PaymentScheme|string $paymentScheme,
        int $installmentCount,
    ): Invoice {
        return DB::transaction(function () use ($lead, $actor, $clientNominal, $partnerNominal, $paymentScheme, $installmentCount): Invoice {
            $lockedLead = Lead::query()->with('invoices')->lockForUpdate()->findOrFail($lead->id);

            FinanceAuthorization::ensureProjectOwnership($lockedLead->project, $actor, 'Manage:Invoices');

            if ($lockedLead->status !== LeadStatus::DRAFT) {
                throw ValidationException::withMessages([
                    'lead' => 'Nominal dan skema pembayaran hanya dapat diatur sebelum calon klien resmi menjadi Klien.',
                ]);
            }

            if ($lockedLead->invoices->contains(fn (Invoice $invoice): bool => $invoice->status !== InvoiceStatus::DRAFT)) {
                throw ValidationException::withMessages([
                    'invoice' => 'Nominal dan skema pembayaran tidak dapat diubah setelah Invoice diterbitkan.',
                ]);
            }

            $scheme = $paymentScheme instanceof PaymentScheme
                ? $paymentScheme
                : PaymentScheme::from($paymentScheme);
            $termCount = $scheme === PaymentScheme::SINGLE_PAYMENT ? 1 : $installmentCount;

            if ($clientNominal <= 0) {
                throw ValidationException::withMessages(['client_nominal' => 'Nominal Klien wajib lebih dari nol.']);
            }

            if ($scheme === PaymentScheme::INSTALLMENT && ! in_array($termCount, [2, 3], true)) {
                throw ValidationException::withMessages(['installment_count' => 'Jumlah termin hanya dapat diatur menjadi 2 atau 3.']);
            }

            $isPartner = $lockedLead->client_type === ClientType::PARTNER;
            $normalizedPartnerNominal = $isPartner ? (float) $partnerNominal : 0.0;

            if ($isPartner && ($normalizedPartnerNominal <= 0 || $normalizedPartnerNominal > $clientNominal)) {
                throw ValidationException::withMessages([
                    'partner_nominal' => 'Nominal Mitra wajib lebih dari nol dan tidak boleh melebihi Nominal Klien.',
                ]);
            }

            $lockedLead->update([
                'client_nominal' => $clientNominal,
                'partner_nominal' => $isPartner ? $normalizedPartnerNominal : null,
                'payment_scheme' => $scheme->value,
                'installment_count' => $termCount,
            ]);

            $clientInvoice = $this->createActivationInvoice->execute($lockedLead->fresh());
            $clientTermAmount = $scheme === PaymentScheme::INSTALLMENT
                ? floor($clientNominal / $termCount)
                : $clientNominal;
            $partnerTermAmount = $scheme === PaymentScheme::INSTALLMENT
                ? floor($normalizedPartnerNominal / $termCount)
                : $normalizedPartnerNominal;

            Invoice::query()
                ->where('lead_id', $lockedLead->id)
                ->where('invoice_type', InvoiceType::ACTIVATION->value)
                ->where('status', InvoiceStatus::DRAFT->value)
                ->where('audience', InvoiceAudience::CLIENT->value)
                ->update(['subtotal' => $clientTermAmount]);

            Invoice::query()
                ->where('lead_id', $lockedLead->id)
                ->where('invoice_type', InvoiceType::ACTIVATION->value)
                ->where('status', InvoiceStatus::DRAFT->value)
                ->where('audience', InvoiceAudience::PARTNER->value)
                ->update(['subtotal' => $partnerTermAmount]);

            return $clientInvoice->fresh();
        });
    }
}
