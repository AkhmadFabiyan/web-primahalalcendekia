<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Notifications\Actions\SendNotificationAction;
use App\Domain\Payments\Events\TermPaymentApproved;
use App\Events\LeadConvertedToProject;
use App\Events\PaymentVerified;
use App\Models\User;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Collection;

class NotificationEventSubscriber
{
    protected SendNotificationAction $sendNotification;

    public function __construct(SendNotificationAction $sendNotification)
    {
        $this->sendNotification = $sendNotification;
    }

    public function handleLeadConvertedToProject(LeadConvertedToProject $event): void
    {
        $project = $event->project;
        $financeUsers = $this->usersWithRole('Finance');

        if ($financeUsers->isEmpty()) {
            return;
        }

        $this->sendNotification->execute(
            $financeUsers,
            'LEAD_DEAL',
            'Calon Klien Resmi Menjadi Klien',
            'Project sudah aktif dan jadwal penagihan sudah tersedia.',
            'HIGH',
            $project->id,
            'Project',
            $project->id,
            '/dashboard/invoices'
        );
    }

    public function handlePaymentVerified(PaymentVerified $event): void
    {
        $payment = $event->payment;
        $adminUsers = $this->usersWithRole('Admin Perusahaan');

        if ($adminUsers->isEmpty()) {
            return;
        }

        $this->sendNotification->execute(
            $adminUsers,
            'PAYMENT_VERIFIED',
            'Pembayaran Diverifikasi',
            'Project telah aktif dan siap diproses.',
            'MEDIUM',
            $payment->invoice->project_id ?? null,
            'Payment',
            $payment->id,
            '/dashboard/document-sihalal'
        );
    }

    public function handleTermPaymentApproved(TermPaymentApproved $event): void
    {
        $project = $event->project;

        if ($project) {
            $adminUsers = $this->usersWithRole('Admin Perusahaan');
            if ($adminUsers->isNotEmpty()) {
                $this->sendNotification->execute(
                    $adminUsers,
                    'PAYMENT_VERIFIED',
                    'Aktivasi Project',
                    'Pembayaran Termin 1 disetujui. Project telah aktif.',
                    'HIGH',
                    $project->id,
                    'Project',
                    $project->id,
                    '/dashboard/document-sihalal'
                );
            }
        }
    }

    public function subscribe(Dispatcher $events): void
    {
        $events->listen(
            LeadConvertedToProject::class,
            [NotificationEventSubscriber::class, 'handleLeadConvertedToProject']
        );

        $events->listen(
            PaymentVerified::class,
            [NotificationEventSubscriber::class, 'handlePaymentVerified']
        );

        $events->listen(
            TermPaymentApproved::class,
            [NotificationEventSubscriber::class, 'handleTermPaymentApproved']
        );
    }

    private function usersWithRole(string $role): Collection
    {
        return User::query()
            ->whereHas('roles', fn ($query) => $query->where('name', $role)->where('guard_name', 'web'))
            ->get();
    }
}
