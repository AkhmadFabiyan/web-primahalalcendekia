<?php

namespace App\Domain\Projects\Actions;

use App\Enums\LphInstitute;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SaveLphInvoiceAction
{
    public function execute(
        Project $project,
        User $actor,
        LphInstitute $issuer,
        string $invoiceNumber,
        float $amount,
        string $dueDate,
        UploadedFile|string $document,
    ): Project {
        return DB::transaction(function () use ($project, $actor, $issuer, $invoiceNumber, $amount, $dueDate, $document): Project {
            $lockedProject = Project::query()->lockForUpdate()->findOrFail($project->id);

            if (! $actor->can('Manage:GovernmentInvoice') && ! $actor->can('Override:Workflow')) {
                throw new AuthorizationException('Anda tidak memiliki izin mengelola Invoice LPH.');
            }

            if (in_array($lockedProject->status, [ProjectStatus::WAITING_ACTIVATION, ProjectStatus::CANCELLED], true)) {
                throw new InvalidArgumentException('Invoice LPH hanya dapat dicatat pada Project aktif.');
            }

            $isAssigned = ProjectAssignment::query()
                ->where('project_id', $lockedProject->id)
                ->where('user_id', $actor->id)
                ->where('assignment_role', 'Admin Perusahaan')
                ->whereNull('ended_at')
                ->exists();

            if (! $isAssigned && ! $actor->can('Override:Workflow')) {
                throw new AuthorizationException('Hanya PIC Admin Perusahaan aktif yang dapat mencatat Invoice LPH.');
            }

            if ($amount <= 0) {
                throw new InvalidArgumentException('Nominal Invoice LPH harus lebih dari nol.');
            }

            $lockedProject->update([
                'lph_invoice_issuer' => $issuer->value,
                'lph_invoice_number' => $invoiceNumber,
                'lph_invoice_amount' => $amount,
                'lph_invoice_due_date' => $dueDate,
                'lph_invoice_recorded_by' => $actor->id,
            ]);

            $lockedProject->addMedia($document)->toMediaCollection('lph-invoice');

            return $lockedProject->refresh();
        });
    }

    public function recordPayment(
        Project $project,
        User $actor,
        string $paidAt,
        UploadedFile|string $proof,
    ): Project {
        return DB::transaction(function () use ($project, $actor, $paidAt, $proof): Project {
            $lockedProject = Project::query()->lockForUpdate()->findOrFail($project->id);

            if (! $actor->can('Manage:GovernmentInvoice') && ! $actor->can('Override:Workflow')) {
                throw new AuthorizationException('Anda tidak memiliki izin mengelola Invoice LPH.');
            }

            if (! $lockedProject->lph_invoice_number || ! $lockedProject->hasMedia('lph-invoice')) {
                throw new InvalidArgumentException('Dokumen Invoice LPH harus tersedia sebelum pembayaran dicatat.');
            }

            $isAssigned = ProjectAssignment::query()
                ->where('project_id', $lockedProject->id)
                ->where('user_id', $actor->id)
                ->where('assignment_role', 'Admin Perusahaan')
                ->whereNull('ended_at')
                ->exists();

            if (! $isAssigned && ! $actor->can('Override:Workflow')) {
                throw new AuthorizationException('Hanya PIC Admin Perusahaan aktif yang dapat mencatat pembayaran LPH.');
            }

            $lockedProject->addMedia($proof)->toMediaCollection('lph-payment-proof');
            $lockedProject->update([
                'lph_invoice_paid_at' => $paidAt,
                'lph_invoice_recorded_by' => $actor->id,
            ]);

            return $lockedProject->refresh();
        });
    }
}
