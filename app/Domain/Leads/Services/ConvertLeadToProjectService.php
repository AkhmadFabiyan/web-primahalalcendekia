<?php

namespace App\Domain\Leads\Services;

use App\Enums\ClientType;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\LeadStatus;
use App\Enums\ProjectStatus;
use App\Events\LeadConvertedToProject;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * @deprecated Digantikan oleh ApproveTermPaymentService yang membuat Project dan Client secara atomik dari Invoice.
 */
class ConvertLeadToProjectService
{
    public function execute(Lead $lead): Project
    {
        return DB::transaction(function () use ($lead) {
            $lead = Lead::query()->lockForUpdate()->findOrFail($lead->id);

            if ($lead->status !== LeadStatus::DRAFT) {
                throw new \Exception('Calon klien hanya dapat diproses menjadi Project saat masih berstatus Draf.');
            }

            if ($lead->payment_scheme === 'INSTALLMENT' && (int) $lead->installment_count < 2) {
                throw new \InvalidArgumentException('Skema cicilan wajib memiliki minimal 2 termin.');
            }

            if ($lead->payment_scheme === 'SINGLE_PAYMENT' && (int) $lead->installment_count !== 1) {
                throw new \InvalidArgumentException('Skema sekali bayar wajib memiliki tepat 1 termin.');
            }

            foreach ([
                'company_name', 'company_type', 'business_sector', 'address', 'city',
                'province', 'postal_code', 'pic_name', 'pic_phone',
            ] as $requiredField) {
                if (blank($lead->{$requiredField})) {
                    throw new \InvalidArgumentException('Data calon klien belum lengkap. Lengkapi data wajib sebelum menjadikannya Klien.');
                }
            }

            if ((float) $lead->client_nominal <= 0) {
                throw new \InvalidArgumentException('Nominal Klien wajib lebih dari nol.');
            }

            if ($lead->client_type === ClientType::PARTNER) {
                if ((float) $lead->partner_nominal <= 0) {
                    throw new \InvalidArgumentException('Nominal Mitra wajib lebih dari nol.');
                }

            }

            $partnerId = $lead->client_type === ClientType::PARTNER
                ? $lead->partner_id
                : null;

            // Client lookup/create
            $normalizedCompanyName = strtolower(trim($lead->company_name));
            $client = Client::where(DB::raw('LOWER(company_name)'), $normalizedCompanyName)->first();

            if ($client) {
                $clientId = $client->id;
                $businessId = $client->business_id;
            } else {
                // Client ID Generation: PHC-HAL-YYYY-XXXX
                $year = date('Y');
                $prefix = "PHC-HAL-{$year}-";

                // lockForUpdate to ensure concurrency safety
                $lastClient = Client::where('business_id', 'like', "{$prefix}%")
                    ->lockForUpdate()
                    ->orderBy('business_id', 'desc')
                    ->first();

                $sequence = 1;
                if ($lastClient) {
                    $lastSequence = (int) substr($lastClient->business_id, -4);
                    $sequence = $lastSequence + 1;
                }
                $businessId = $prefix.str_pad($sequence, 4, '0', STR_PAD_LEFT);

                $client = Client::create([
                    'business_id' => $businessId,
                    'client_type' => $lead->client_type,
                    'partner_id' => $partnerId,
                    'company_name' => $lead->company_name,
                    'company_type' => $lead->company_type,
                    'business_sector' => $lead->business_sector,
                    'address' => $lead->address,
                    'city' => $lead->city,
                    'province' => $lead->province,
                    'postal_code' => $lead->postal_code,
                    'pic_name' => $lead->pic_name,
                    'pic_phone' => $lead->pic_phone,
                    'foundation_name' => $lead->foundation_name,
                    'slhs_status' => $lead->slhs_status,
                    'owner_name' => $lead->owner_name,
                    'owner_phone' => $lead->owner_phone,
                    'penyelia_name' => $lead->penyelia_name,
                    'penyelia_phone' => $lead->penyelia_phone,
                    'penyelia_email' => $lead->penyelia_email,
                    'penyelia_education' => $lead->penyelia_education,
                ]);

                $clientId = $client->id;
            }

            $project = Project::create([
                'client_id' => $clientId,
                'project_name' => "{$businessId} — {$lead->service_type->value}",
                'service_type' => $lead->service_type,
                'package_type' => $lead->package_type,
                'client_nominal' => $lead->client_nominal,
                'partner_nominal' => $lead->partner_nominal,
                'payment_scheme' => $lead->payment_scheme,
                'installment_count' => $lead->installment_count,
                'status' => ProjectStatus::WAITING_ACTIVATION,
            ]);

            // Extract year and sequence for Invoice Generation
            $parts = explode('-', $businessId);
            $year = $parts[2] ?? date('Y');
            $sequence = isset($parts[3]) ? (int) $parts[3] : 1;

            $installmentCount = (int) $project->installment_count;
            $clientNominal = (int) $project->client_nominal;
            $partnerNominal = (int) $project->partner_nominal;
            $paymentScheme = $project->payment_scheme;

            $clientBaseAmount = $paymentScheme === 'INSTALLMENT' ? intdiv($clientNominal, max(2, $installmentCount)) : $clientNominal;
            $partnerBaseAmount = $paymentScheme === 'INSTALLMENT' ? intdiv($partnerNominal, max(2, $installmentCount)) : $partnerNominal;

            // Calculate starting sequence for invoice
            $lastInvoice = Invoice::whereHas('project', function ($q) use ($clientId) {
                $q->where('client_id', $clientId);
            })->where('invoice_number', 'like', 'INV/PHC/%')->orderBy('created_at', 'desc')->first();

            $clientInvoiceSequence = 0;
            if ($lastInvoice) {
                $parts = explode('-', $lastInvoice->invoice_number);
                if (isset($parts[1]) && is_numeric($parts[1])) {
                    $clientInvoiceSequence = (int) $parts[1];
                }
            }

            for ($i = 1; $i <= $installmentCount; $i++) {
                $clientInvoiceSequence++;

                $billingGroupId = Str::uuid()->toString();

                $invoiceType = InvoiceType::ACTIVATION;
                if ($i > 1 && $i < $installmentCount) {
                    $invoiceType = InvoiceType::INSTALLMENT;
                } elseif ($i > 1 && $i === $installmentCount) {
                    $invoiceType = InvoiceType::SETTLEMENT;
                }

                $invoiceNumberClient = "INV/PHC/{$year}/".str_pad($sequence, 4, '0', STR_PAD_LEFT).'-'.str_pad($clientInvoiceSequence, 2, '0', STR_PAD_LEFT).'-C';

                $clientAmount = $clientBaseAmount;
                if ($i === $installmentCount) {
                    $clientAmount = $clientNominal - ($clientBaseAmount * ($installmentCount - 1));
                }

                Invoice::create([
                    'project_id' => $project->id,
                    'invoice_number' => $invoiceNumberClient,
                    'invoice_type' => $invoiceType,
                    'billing_group_id' => $billingGroupId,
                    'audience' => InvoiceAudience::CLIENT,
                    'partner_id' => null,
                    'billing_snapshot' => [
                        'company_name' => $client->company_name,
                        'address' => $client->address,
                        'pic_name' => $client->pic_name,
                        'pic_phone' => $client->pic_phone,
                    ],
                    'sequence' => $i,
                    'subtotal' => $clientAmount,
                    'discount_total' => 0,
                    'status' => InvoiceStatus::DRAFT,
                    'issued_at' => now(),
                    'due_date' => now()->addDays(7 + (($i - 1) * 30)),
                ]);

                if ($lead->client_type === ClientType::PARTNER) {
                    $invoiceNumberPartner = "INV/PHC/{$year}/".str_pad($sequence, 4, '0', STR_PAD_LEFT).'-'.str_pad($clientInvoiceSequence, 2, '0', STR_PAD_LEFT).'-P';
                    $partnerAmount = $partnerBaseAmount;
                    if ($i === $installmentCount) {
                        $partnerAmount = $partnerNominal - ($partnerBaseAmount * ($installmentCount - 1));
                    }

                    Invoice::create([
                        'project_id' => $project->id,
                        'invoice_number' => $invoiceNumberPartner,
                        'invoice_type' => $invoiceType,
                        'billing_group_id' => $billingGroupId,
                        'audience' => InvoiceAudience::PARTNER,
                        'partner_id' => $partnerId,
                        'billing_snapshot' => [
                            'company_name' => $client->company_name,
                            'address' => $client->address,
                            'pic_name' => $client->pic_name,
                            'pic_phone' => $client->pic_phone,
                        ],
                        'sequence' => $i,
                        'subtotal' => $partnerAmount,
                        'discount_total' => 0,
                        'status' => InvoiceStatus::DRAFT,
                        'issued_at' => now(),
                        'due_date' => now()->addDays(7 + (($i - 1) * 30)),
                    ]);
                }
            }

            $lead->update(['status' => LeadStatus::DEAL]);

            DB::afterCommit(fn () => event(new LeadConvertedToProject($lead, $project)));

            return $project;
        });
    }

}
