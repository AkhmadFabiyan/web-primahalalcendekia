<?php

namespace Tests\Feature\Audit;

use App\Events\LeadConvertedToProject;
use App\Events\PaymentVerified;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationSubscriberTest extends TestCase
{
    use RefreshDatabase;

    public function test_lead_converted_event_sends_notification()
    {
        Role::findOrCreate('Finance', 'web');
        $financeUser = User::factory()->create();
        $financeUser->assignRole('Finance');

        $lead = \Mockery::mock(Lead::class);
        $project = Project::factory()->create();

        event(new LeadConvertedToProject($lead, $project));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $financeUser->id,
        ]);

        $notification = $financeUser->notifications()->first();
        $this->assertEquals('LEAD_DEAL', $notification->data['type_event']);
        $this->assertEquals($project->id, $notification->data['project_id']);
    }

    public function test_payment_verified_event_sends_notification()
    {
        Role::findOrCreate('Admin Perusahaan', 'web');
        $adminUser = User::factory()->create();
        $adminUser->assignRole('Admin Perusahaan');

        $project = Project::factory()->create();

        $invoice = new Invoice;
        $invoice->id = Str::orderedUuid()->toString();
        $invoice->project_id = $project->id;

        $payment = new Payment;
        $payment->id = Str::orderedUuid()->toString();
        $payment->invoice_id = $invoice->id;
        $payment->setRelation('invoice', $invoice);

        event(new PaymentVerified($payment, $invoice));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $adminUser->id,
        ]);

        $notification = $adminUser->notifications()->first();
        $this->assertEquals('PAYMENT_VERIFIED', $notification->data['type_event']);
        $this->assertEquals($project->id, $notification->data['project_id']);
        $this->assertEquals($payment->id, $notification->data['entity_id']);
    }
}
