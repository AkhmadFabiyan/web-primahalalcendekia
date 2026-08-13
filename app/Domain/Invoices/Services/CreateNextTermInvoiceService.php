<?php

namespace App\Domain\Invoices\Services;

use App\Enums\ClientType;
use App\Enums\FinancialDirection;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateNextTermInvoiceService
{
    public function execute(Invoice $paidClientInvoice): void
    {
        DB::transaction(function () use ($paidClientInvoice): void {
            $current = Invoice::query()->lockForUpdate()->findOrFail($paidClientInvoice->id);

            if ($current->audience !== InvoiceAudience::CLIENT || $current->status !== InvoiceStatus::PAID) {
                return;
            }

            $current->loadMissing(['project.client', 'lead']);
            $project = $current->project;
            $lead = $current->lead;
            $installmentCount = (int) ($project?->installment_count ?? $lead?->installment_count ?? 1);
            $nextSequence = $current->sequence + 1;

            if ($nextSequence > $installmentCount || ! $project) {
                return;
            }

            if (Invoice::query()->where('project_id', $project->id)->where('sequence', $nextSequence)->where('audience', InvoiceAudience::CLIENT->value)->exists()) {
                return;
            }

            $invoiceType = $nextSequence === $installmentCount ? InvoiceType::SETTLEMENT : InvoiceType::INSTALLMENT;
            $billingGroupId = (string) Str::uuid();
            $clientAmount = $this->termAmount((float) $project->client_nominal, $installmentCount, $nextSequence);
            preg_match('/(\d{4})$/', $project->client->business_id, $matches);
            $clientSequence = $matches[1] ?? '0000';
            $numberPrefix = 'INV/PHC/'.now()->format('Y').'/'.$clientSequence.'-'.str_pad((string) $nextSequence, 2, '0', STR_PAD_LEFT);

            Invoice::create([
                'project_id' => $project->id,
                'lead_id' => $lead?->id,
                'invoice_number' => $numberPrefix.'-C',
                'invoice_type' => $invoiceType,
                'financial_direction' => FinancialDirection::RECEIVABLE,
                'billing_group_id' => $billingGroupId,
                'audience' => InvoiceAudience::CLIENT,
                'billing_snapshot' => [
                    'company_name' => $project->client->company_name,
                    'address' => $project->client->address,
                    'pic_name' => $project->client->pic_name,
                    'pic_phone' => $project->client->pic_phone,
                ],
                'sequence' => $nextSequence,
                'subtotal' => $clientAmount,
                'discount_total' => 0,
                'status' => InvoiceStatus::DRAFT,
                'issued_at' => now(),
                'due_date' => $current->due_date->copy()->addDays(30),
            ]);

            $clientType = $lead?->client_type ?? $project->client->client_type;
            if ($clientType !== ClientType::PARTNER || (float) $project->partner_nominal <= 0) {
                return;
            }

            Invoice::create([
                'project_id' => $project->id,
                'lead_id' => $lead?->id,
                'invoice_number' => $numberPrefix.'-P',
                'invoice_type' => $invoiceType,
                'financial_direction' => FinancialDirection::PAYABLE,
                'billing_group_id' => $billingGroupId,
                'audience' => InvoiceAudience::PARTNER,
                'partner_id' => $lead?->partner_id ?? $project->client->partner_id,
                'billing_snapshot' => [
                    'company_name' => $project->client->company_name,
                    'address' => $project->client->address,
                    'pic_name' => $project->client->pic_name,
                    'pic_phone' => $project->client->pic_phone,
                ],
                'sequence' => $nextSequence,
                'subtotal' => $this->termAmount((float) $project->partner_nominal, $installmentCount, $nextSequence),
                'discount_total' => 0,
                'status' => InvoiceStatus::DRAFT,
                'issued_at' => now(),
                'due_date' => $current->due_date->copy()->addDays(30),
            ]);
        });
    }

    private function termAmount(float $total, int $count, int $sequence): float
    {
        $base = floor($total / max(1, $count));

        return $sequence === $count ? $total - ($base * ($count - 1)) : $base;
    }
}
