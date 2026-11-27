<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Clients\Enums\ClientType;
use App\Modules\Clients\Models\Client;
use App\Modules\Projects\Enums\CertificateDeliveryStatus;
use App\Modules\Projects\Enums\ProjectStatus;
use App\Modules\Projects\Models\Certificate;
use App\Modules\Projects\Models\Project;
use App\Modules\Projects\Services\CertificateService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificateDeliveryTest extends TestCase
{
    use RefreshDatabase;

    protected User $actor;
    protected Project $project;
    protected Certificate $certificate;
    protected CertificateService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = User::factory()->create();
        $client = Client::factory()->create(['client_type' => ClientType::DIRECT]);
        $this->project = Project::factory()->create([
            'client_id' => $client->id,
            'status' => ProjectStatus::CERTIFICATE_ISSUED,
        ]);
        $this->certificate = Certificate::create([
            'project_id' => $this->project->id,
            'certificate_number' => 'CERT-001',
            'issued_at' => now(),
            'uploaded_by' => $this->actor->id,
        ]);
        $this->service = app(CertificateService::class);
    }

    public function test_default_status_is_not_processed_and_moves_forward()
    {
        $this->assertEquals(CertificateDeliveryStatus::NOT_PROCESSED, $this->certificate->fresh()->delivery_status);

        foreach (['PRINTED', 'FRAMED', 'PACKED'] as $status) {
            $this->service->updateDelivery($this->certificate, ['delivery_status' => $status], $this->actor);
        }
        $this->service->updateDelivery($this->certificate, [
            'delivery_status' => 'SHIPPING', 'courier' => 'JNE', 'tracking_number' => 'RESI123',
        ], $this->actor);

        $fresh = $this->certificate->fresh();
        $this->assertEquals(CertificateDeliveryStatus::SHIPPING, $fresh->delivery_status);
        $this->assertEquals('RESI123', $fresh->tracking_number);
        $this->assertNotNull($fresh->delivery_updated_at);
    }

    public function test_status_cannot_go_backwards()
    {
        $this->service->updateDelivery($this->certificate, ['delivery_status' => 'PACKED'], $this->actor);

        $this->expectExceptionMessage('tidak boleh mundur');
        $this->service->updateDelivery($this->certificate, ['delivery_status' => 'NOT_PROCESSED'], $this->actor);
    }

    public function test_shipping_requires_courier_and_tracking()
    {
        $this->expectExceptionMessage('wajib diisi');
        $this->service->updateDelivery($this->certificate, ['delivery_status' => 'SHIPPING'], $this->actor);
    }

    public function test_delivery_can_update_after_project_completed_but_other_fields_stay_locked()
    {
        $this->project->update(['status' => ProjectStatus::COMPLETED]);

        $this->service->updateDelivery($this->certificate, ['delivery_status' => 'PACKED'], $this->actor);
        $this->assertEquals(CertificateDeliveryStatus::PACKED, $this->certificate->fresh()->delivery_status);

        $this->expectExceptionMessage('Project telah berstatus Selesai');
        $this->certificate->fresh()->update(['certificate_number' => 'CERT-XYZ']);
    }

    public function test_delivery_blocked_when_project_cancelled()
    {
        $this->project->update(['status' => ProjectStatus::CANCELLED]);

        $this->expectExceptionMessage('Dibatalkan');
        $this->service->updateDelivery($this->certificate, ['delivery_status' => 'PACKED'], $this->actor);
    }
}
