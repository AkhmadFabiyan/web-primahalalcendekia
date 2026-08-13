<?php

namespace App\Domain\Notifications\Actions;

use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class SendNotificationAction
{
    /**
     * Send notification to one or multiple users.
     *
     * @param  User|Collection|array  $recipients
     */
    public function execute(
        $recipients,
        string $typeEvent,
        string $title,
        string $message,
        string $priority = 'MEDIUM',
        ?string $projectId = null,
        ?string $entity = null,
        ?string $entityId = null,
        ?string $route = null
    ): void {
        Notification::send(
            $recipients,
            new SystemNotification(
                $typeEvent,
                $title,
                $message,
                $priority,
                $projectId,
                $entity,
                $entityId,
                $route
            )
        );
    }
}
