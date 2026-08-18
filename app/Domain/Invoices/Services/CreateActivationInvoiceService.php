<?php

namespace App\Domain\Invoices\Services;

use App\Domain\Invoices\Actions\ReserveClientIdAction;
use App\Enums\ClientType;
use App\Enums\FinancialDirection;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\LeadStatus;
use App\Models\Invoice;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateActivationInvoiceService
{
    public function __construct(
        private readonly ReserveClientIdAction $reserveClientIdAction
    ) {}

    public function execute(Lead $lead): Invoice
    {
        return DB::transaction(function () use ($lead): Invoice {
            $lockedLead = Lead::query()->lockForUpdate()->findOrFail($lead->id);

            if ($lockedLead->status !== LeadStatus::DRAFT) {
                throw new \Exception('Invoice hanya dapat disiapkan saat calon klien masih berstatus Draf.');
            }

            // Validate completeness of commercial data
            foreach ([
                'company_name', 'client_type', 'service_type', 'package_type',
                'client_nominal', 'payment_scheme', 'installment_count',
            ] as $requiredField) {
                if (blank($lockedLead->{$requiredField})) {
                    throw new \InvalidArgumentException('Data calon klien belum lengkap. Lengkapi data wajib sebelum membuat tagihan.');
                }
            }

            if ((float) $lockedLead->client_nominal <= 0) {
                throw new \InvalidArgumentException('Nominal Klien wajib lebih dari nol.');
            }

            if ($lockedLead->client_type === ClientType::PARTNER) {
                if ((float) $lockedLead->partner_nominal <= 0) {
                    throw new \InvalidArgumentException('Nominal Mitra wajib lebih dari nol.');
                }

                if ((float) $lockedLead->partner_nominal > (float) $lockedLead->client_nominal) {
                    throw new \InvalidArgumentException('Nominal Mitra tidak boleh melebihi Nominal Klien.');
                }

            }

            // Calculate nominals
            $installmentCount = (int) $lockedLead->installment_count;
            $clientNominal = (float) $lockedLead->client_nominal;
            $partnerNominal = (float) $lockedLead->partner_nominal;

            $clientBaseAmount = $lockedLead->payment_scheme->value === 'INSTALLMENT'
                ? floor($clientNominal / max(2, $installmentCount))
                : $clientNominal;

            $partnerBaseAmount = $lockedLead->payment_scheme->value === 'INSTALLMENT'
                ? floor($partnerNominal / max(2, $installmentCount))
                : $partnerNominal;

            $snapshotClient = [
                'company_name' => $lockedLead->company_name,
                'address' => $lockedLead->address,
                'pic_name' => $lockedLead->pic_name,
                'pic_phone' => $lockedLead->pic_phone,
            ];

            $existingInvoice = Invoice::query()
                ->where('lead_id', $lockedLead->id)
                ->where('invoice_type', InvoiceType::ACTIVATION)
                ->where('sequence', 1)
                ->where('audience', InvoiceAudience::CLIENT)
                ->lockForUpdate()
                ->first();

            if ($existingInvoice) {
                return $this->synchronizeDraftPair(
                    $lockedLead,
                    $existingInvoice,
                    $snapshotClient,
                    $clientBaseAmount,
                    $partnerBaseAmount,
                );
            }

            $businessId = null;
            if (empty($lockedLead->client_id)) {
                $businessId = $this->reserveClientIdAction->execute($lockedLead);
            } else {
                $lockedLead->load('client');
                $businessId = $lockedLead->client->business_id;
            }

            $parts = explode('-', $businessId);
            $year = $parts[2] ?? date('Y');
            $sequenceStr = isset($parts[3]) ? $parts[3] : '0001';

            $lastInvoice = Invoice::where('invoice_number', 'like', "INV/PHC/{$year}/{$sequenceStr}-%")
                ->orderBy('invoice_number', 'desc')
                ->lockForUpdate()
                ->first();

            $clientInvoiceSequence = 1;
            if ($lastInvoice) {
                $invParts = explode('-', $lastInvoice->invoice_number);
                if (isset($invParts[1]) && is_numeric($invParts[1])) {
                    $clientInvoiceSequence = (int) $invParts[1] + 1;
                }
            }

            $billingGroupId = Str::uuid()->toString();

            $invoiceNumberClient = "INV/PHC/{$year}/{$sequenceStr}-".str_pad($clientInvoiceSequence, 2, '0', STR_PAD_LEFT).'-C';

            $clientInvoice = Invoice::create([
                'lead_id' => $lockedLead->id,
                'project_id' => null, // Project not created yet
                'invoice_number' => $invoiceNumberClient,
                'invoice_type' => InvoiceType::ACTIVATION,
                'billing_group_id' => $billingGroupId,
                'audience' => InvoiceAudience::CLIENT,
                'financial_direction' => FinancialDirection::RECEIVABLE,
                'partner_id' => null,
                'billing_snapshot' => $snapshotClient,
                'sequence' => 1,
                'subtotal' => $clientBaseAmount,
                'discount_total' => 0,
                'status' => InvoiceStatus::DRAFT,
                'issued_at' => now(),
                'due_date' => now()->addDays(7),
            ]);

            if ($lockedLead->client_type === ClientType::PARTNER) {
                $invoiceNumberPartner = "INV/PHC/{$year}/{$sequenceStr}-".str_pad($clientInvoiceSequence, 2, '0', STR_PAD_LEFT).'-P';

                Invoice::create([
                    'lead_id' => $lockedLead->id,
                    'project_id' => null,
                    'invoice_number' => $invoiceNumberPartner,
                    'invoice_type' => InvoiceType::ACTIVATION,
                    'billing_group_id' => $billingGroupId,
                    'audience' => InvoiceAudience::PARTNER,
                    'financial_direction' => FinancialDirection::PAYABLE,
                    'partner_id' => $lockedLead->partner_id,
                    'billing_snapshot' => $snapshotClient,
                    'sequence' => 1,
                    'subtotal' => $partnerBaseAmount,
                    'discount_total' => 0,
                    'status' => InvoiceStatus::DRAFT,
                    'issued_at' => now(),
                    'due_date' => now()->addDays(7),
                ]);
            }

            return $clientInvoice;
        });
    }

    public function isReadyForAutomaticCreation(Lead $lead): bool
    {
        if ($lead->status !== LeadStatus::DRAFT) {
            return false;
        }

        foreach ([
            'company_name', 'client_type', 'service_type', 'package_type',
            'client_nominal', 'payment_scheme', 'installment_count',
        ] as $requiredField) {
            if (blank($lead->{$requiredField})) {
                return false;
            }
        }

        if ((float) $lead->client_nominal <= 0) {
            return false;
        }

        if ($lead->client_type !== ClientType::PARTNER) {
            return true;
        }

        if ((float) $lead->partner_nominal <= 0 || (float) $lead->partner_nominal > (float) $lead->client_nominal) {
            return false;
        }

        return true;
    }

    /** @param array<string, mixed> $snapshot */
    private function synchronizeDraftPair(
        Lead $lead,
        Invoice $clientInvoice,
        array $snapshot,
        float $clientAmount,
        float $partnerAmount,
    ): Invoice {
        if ($clientInvoice->status !== InvoiceStatus::DRAFT) {
            return $clientInvoice;
        }

        $clientInvoice->update([
            'billing_snapshot' => $snapshot,
            'subtotal' => $clientAmount,
        ]);

        $partnerInvoice = Invoice::query()
            ->where('billing_group_id', $clientInvoice->billing_group_id)
            ->where('sequence', $clientInvoice->sequence)
            ->where('audience', InvoiceAudience::PARTNER)
            ->lockForUpdate()
            ->first();

        if ($lead->client_type !== ClientType::PARTNER) {
            if ($partnerInvoice?->status === InvoiceStatus::DRAFT) {
                $partnerInvoice->delete();
            }

            return $clientInvoice->fresh();
        }

        $partnerValues = [
            'lead_id' => $lead->id,
            'project_id' => $clientInvoice->project_id,
            'invoice_type' => $clientInvoice->invoice_type,
            'billing_group_id' => $clientInvoice->billing_group_id,
            'audience' => InvoiceAudience::PARTNER,
            'financial_direction' => FinancialDirection::PAYABLE,
            'partner_id' => $lead->partner_id,
            'billing_snapshot' => $snapshot,
            'sequence' => $clientInvoice->sequence,
            'subtotal' => $partnerAmount,
            'discount_total' => 0,
            'status' => InvoiceStatus::DRAFT,
            'issued_at' => $clientInvoice->issued_at,
            'due_date' => $clientInvoice->due_date,
        ];

        if ($partnerInvoice === null) {
            Invoice::create([
                ...$partnerValues,
                'invoice_number' => preg_replace('/-C$/', '-P', $clientInvoice->invoice_number),
            ]);
        } elseif ($partnerInvoice->status === InvoiceStatus::DRAFT) {
            $partnerInvoice->update($partnerValues);
        }

        return $clientInvoice->fresh();
    }
}
