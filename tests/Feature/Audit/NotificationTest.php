<?php

namespace Tests\Feature\Audit;

use App\Domain\Notifications\Actions\SendNotificationAction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_send_notification_action()
    {
        $user = User::factory()->create();
        
        $action = new SendNotificationAction();
        
        $projectId = Str::orderedUuid()->toString();
        $invoiceId = Str::orderedUuid()->toString();

        $action->execute(
            $user,
            'INVOICE_CREATED',
            'Invoice Baru',
            'Invoice Aktivasi untuk PHC-HAL-2026-0008 telah diterbitkan.',
            'HIGH',
            $projectId,
            'Invoice',
            $invoiceId,
            '/payments/invoices/' . $invoiceId
        );

        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => get_class($user),
            'notifiable_id' => $user->id,
        ]);

        $notification = $user->notifications()->first();
        $this->assertNotNull($notification);
        
        $this->assertEquals('App\Notifications\SystemNotification', $notification->type);
        $this->assertEquals('INVOICE_CREATED', $notification->data['type_event']);
        $this->assertEquals('HIGH', $notification->data['priority']);
        $this->assertEquals('Invoice Baru', $notification->data['title']);
        $this->assertEquals('Invoice Aktivasi untuk PHC-HAL-2026-0008 telah diterbitkan.', $notification->data['body']);
        $this->assertEquals($projectId, $notification->data['project_id']);
        $this->assertEquals('Invoice', $notification->data['entity']);
        $this->assertEquals($invoiceId, $notification->data['entity_id']);
        $this->assertEquals('/payments/invoices/' . $invoiceId, $notification->data['route']);
    }
}

