<?php

namespace App\Notifications;

use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class SystemNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public string $typeEvent;

    public string $title;

    public string $message;

    public string $priority;

    public ?string $projectId;

    public ?string $entity;

    public ?string $entityId;

    public ?string $route;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        string $typeEvent,
        string $title,
        string $message,
        string $priority = 'MEDIUM',
        ?string $projectId = null,
        ?string $entity = null,
        ?string $entityId = null,
        ?string $route = null
    ) {
        $this->typeEvent = $typeEvent;
        $this->title = $title;
        $this->message = $message;
        $this->priority = $priority;
        $this->projectId = $projectId;
        $this->entity = $entity;
        $this->entityId = $entityId;
        $this->route = $route;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $filamentNotification = FilamentNotification::make()
            ->title($this->title)
            ->body($this->message)
            ->icon($this->getIconForType())
            ->color($this->getColorForPriority());

        if ($this->route) {
            $filamentNotification->actions([
                Action::make('view')
                    ->label('Lihat')
                    ->button()
                    ->url($this->route, shouldOpenInNewTab: false)
                    ->markAsRead(),
            ]);
        }

        $filamentData = $filamentNotification->getDatabaseMessage();

        return array_merge($filamentData, [
            'type_event' => $this->typeEvent,
            'priority' => $this->priority,
            'project_id' => $this->projectId,
            'entity' => $this->entity,
            'entity_id' => $this->entityId,
            'route' => $this->route,
        ]);
    }

    protected function getIconForType(): string
    {
        return match ($this->typeEvent) {
            'LEAD_DEAL' => 'heroicon-o-currency-dollar',
            'INVOICE_CREATED' => 'heroicon-o-document-text',
            'PAYMENT_VERIFIED', 'PAYMENT_COMPLETED' => 'heroicon-o-check-badge',
            'DOCUMENTS_COMPLETED' => 'heroicon-o-folder-open',
            'ENTRY_COMPLETED', 'AUDIT_COMPLETED', 'WORKFLOW_COMPLETED' => 'heroicon-o-check-circle',
            'ENTRY_REVISION_REQUESTED', 'AUDIT_REVISION_REQUESTED' => 'heroicon-o-exclamation-circle',
            'ENTRY_APPROVED', 'AUDIT_APPROVED' => 'heroicon-o-hand-thumb-up',
            'AUDIT_SCHEDULED' => 'heroicon-o-calendar',
            'CERTIFICATE_UPLOADED' => 'heroicon-o-academic-cap',
            default => 'heroicon-o-bell',
        };
    }

    protected function getColorForPriority(): string
    {
        return match (strtoupper($this->priority)) {
            'HIGH' => 'danger',
            'MEDIUM' => 'warning',
            default => 'primary',
        };
    }
}
