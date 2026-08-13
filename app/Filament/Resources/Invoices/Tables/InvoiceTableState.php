<?php

namespace App\Filament\Resources\Invoices\Tables;

use App\Domain\Invoices\Support\FinanceAuthorization;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\LeadStatus;
use App\Enums\PaymentScheme;
use App\Enums\PaymentStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Filament\Resources\DocumentSihalals\DocumentSihalalResource;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Payment;
use Illuminate\Support\Collection;

class InvoiceTableState
{
    public static function clientInvoice(Lead $lead, int $sequence): ?Invoice
    {
        return $lead->invoices->first(fn (Invoice $invoice): bool => $invoice->audience === InvoiceAudience::CLIENT && $invoice->sequence === $sequence);
    }

    public static function partnerInvoice(Lead $lead, int $sequence): ?Invoice
    {
        return $lead->invoices->first(fn (Invoice $invoice): bool => $invoice->audience === InvoiceAudience::PARTNER && $invoice->sequence === $sequence);
    }

    public static function governmentInvoice(Lead $lead): ?Invoice
    {
        return $lead->project?->invoices->first(fn (Invoice $invoice): bool => $invoice->audience === InvoiceAudience::GOVERNMENT
            && $invoice->status !== InvoiceStatus::CANCELLED);
    }

    public static function paymentSchemeLabel(Lead $lead): string
    {
        return $lead->payment_scheme === PaymentScheme::INSTALLMENT
            ? "Termin {$lead->installment_count}x"
            : 'Sekali Bayar (1x)';
    }

    public static function currentTermSequence(Lead $lead): int
    {
        $termCount = max(1, (int) $lead->installment_count);

        foreach (range(1, $termCount) as $sequence) {
            if (self::clientInvoice($lead, $sequence)?->status !== InvoiceStatus::PAID) {
                return $sequence;
            }
        }

        return $termCount;
    }

    public static function currentTermLabel(Lead $lead): string
    {
        $current = self::currentTermSequence($lead);
        $total = max(1, (int) $lead->installment_count);

        return $lead->payment_scheme === PaymentScheme::INSTALLMENT
            ? "Termin {$current}/{$total}"
            : 'Sekali Bayar 1/1';
    }

    public static function currentTermInvoice(Lead $lead): ?Invoice
    {
        return self::clientInvoice($lead, self::currentTermSequence($lead));
    }

    public static function currentTermStatus(Lead $lead): InvoiceStatus|string
    {
        return self::currentTermInvoice($lead)?->status ?? 'Belum Dibentuk';
    }

    public static function governmentInvoiceColumnState(Lead $lead): string
    {
        $invoice = self::governmentInvoice($lead);

        if ($invoice !== null) {
            if ($invoice->status === InvoiceStatus::PAID) {
                return 'Lunas';
            }

            return self::pendingGovernmentPayment($lead)
                ? 'Menunggu Verifikasi'
                : 'Menunggu Pembayaran';
        }

        return self::canOpenGovernmentInvoiceProcess($lead)
            ? 'Unggah Invoice Negara'
            : 'Belum Ada';
    }

    public static function governmentInvoiceProcessUrl(Lead $lead): ?string
    {
        if (! self::canOpenGovernmentInvoiceProcess($lead)) {
            return null;
        }

        return DocumentSihalalResource::getUrl('index', [
            'tableSearch' => $lead->project->project_number,
        ]);
    }

    public static function pendingPayment(Lead $lead, int $sequence): ?Payment
    {
        return self::clientInvoice($lead, $sequence)?->payments
            ->first(fn (Payment $payment): bool => $payment->status === PaymentStatus::PENDING);
    }

    public static function latestPayment(Lead $lead, int $sequence): ?Payment
    {
        return self::clientInvoice($lead, $sequence)?->payments
            ->sortByDesc('created_at')
            ->first();
    }

    public static function financePicName(Lead $lead): ?string
    {
        return $lead->project?->assignments
            ->first(fn ($assignment): bool => $assignment->assignment_role === 'Finance' && $assignment->ended_at === null)
            ?->user?->name;
    }

    public static function isDownloadable(?Invoice $invoice): bool
    {
        return $invoice
            && in_array($invoice->audience, [InvoiceAudience::CLIENT, InvoiceAudience::PARTNER], true)
            && in_array($invoice->status, [InvoiceStatus::PUBLISHED, InvoiceStatus::PARTIAL, InvoiceStatus::PAID], true);
    }

    public static function payableInvoices(Lead $lead): array
    {
        return self::allInvoices($lead)
            ->filter(function (Invoice $invoice): bool {
                if (! in_array($invoice->audience, [InvoiceAudience::CLIENT, InvoiceAudience::PARTNER, InvoiceAudience::GOVERNMENT], true)) {
                    return false;
                }

                if (! in_array($invoice->status, [InvoiceStatus::PUBLISHED, InvoiceStatus::PARTIAL], true)) {
                    return false;
                }

                return $invoice->audience === InvoiceAudience::PARTNER
                    || ! $invoice->payments->contains(fn (Payment $payment): bool => $payment->status === PaymentStatus::PENDING);
            })
            ->sortBy(fn (Invoice $invoice): string => sprintf('%03d-%s', $invoice->sequence, $invoice->audience->value))
            ->mapWithKeys(fn (Invoice $invoice): array => [
                $invoice->id => sprintf(
                    'Invoice %s — %s — %s — Rp %s',
                    $invoice->audience->getLabel(),
                    $invoice->audience === InvoiceAudience::GOVERNMENT ? 'LPH / Negara' : 'Termin '.$invoice->sequence,
                    $invoice->invoice_number,
                    number_format($invoice->remainingAmount(), 0, ',', '.'),
                ),
            ])
            ->all();
    }

    public static function payableInvoice(Lead $lead, string $invoiceId): ?Invoice
    {
        if (! array_key_exists($invoiceId, self::payableInvoices($lead))) {
            return null;
        }

        return self::allInvoices($lead)->firstWhere('id', $invoiceId);
    }

    public static function pendingGovernmentPayment(Lead $lead): ?Payment
    {
        return self::governmentInvoice($lead)?->payments
            ->first(fn (Payment $payment): bool => $payment->status === PaymentStatus::PENDING);
    }

    public static function draftTerms(Lead $lead): array
    {
        return collect([1, 2, 3])->mapWithKeys(function (int $sequence) use ($lead): array {
            $invoice = self::clientInvoice($lead, $sequence);

            return $invoice?->status === InvoiceStatus::DRAFT ? [$sequence => "Termin {$sequence}"] : [];
        })->all();
    }

    public static function canManageFinance(Lead $lead): bool
    {
        $user = auth()->user();

        return FinanceAuthorization::canManageProject($user, $lead->project, 'Manage:Invoices');
    }

    public static function canVerifyPayments(Lead $lead): bool
    {
        $user = auth()->user();

        return FinanceAuthorization::canManageProject($user, $lead->project, 'Verify:Payments');
    }

    public static function canConfigureBilling(Lead $lead): bool
    {
        return self::canManageFinance($lead)
            && $lead->status === LeadStatus::DRAFT
            && $lead->invoices->every(fn (Invoice $invoice): bool => $invoice->status === InvoiceStatus::DRAFT);
    }

    private static function canOpenGovernmentInvoiceProcess(Lead $lead): bool
    {
        $user = auth()->user();

        return $lead->project !== null
            && self::governmentInvoice($lead) === null
            && $lead->project->tasks->contains(fn ($task): bool => $task->task_type === TaskType::GOVERNMENT_INVOICE
                && in_array($task->status, [TaskStatus::TODO, TaskStatus::IN_PROGRESS], true))
            && $user !== null
            && ($user->can('Manage:GovernmentInvoice') || $user->can('Override:Workflow'));
    }

    /** @return Collection<int, Invoice> */
    private static function allInvoices(Lead $lead): Collection
    {
        return $lead->invoices
            ->concat($lead->project?->invoices ?? collect())
            ->unique('id')
            ->values();
    }
}
