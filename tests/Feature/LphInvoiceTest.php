<?php

namespace Tests\Feature;

use App\Domain\Projects\Actions\SaveLphInvoiceAction;
use App\Enums\LphInstitute;
use App\Enums\ProjectStatus;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LphInvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_lph_invoice_is_stored_on_project_and_never_creates_invoice_record(): void
    {
        Storage::fake('public');
        $project = Project::factory()->create(['status' => ProjectStatus::ACTIVE]);
        $actor = $this->adminAssignedTo($project);

        $result = app(SaveLphInvoiceAction::class)->execute(
            $project,
            $actor,
            LphInstitute::BRAWIJAYA,
            'INV/LPH/001',
            5_000_000,
            now()->addDays(7)->toDateString(),
            UploadedFile::fake()->create('lph.pdf', 100),
        );

        $this->assertSame('INV/LPH/001', $result->lph_invoice_number);
        $this->assertSame('5000000.00', $result->lph_invoice_amount);
        $this->assertTrue($result->hasMedia('lph-invoice'));
        $this->assertSame('Menunggu Pembayaran', $result->lph_invoice_status);
        $this->assertSame(0, Invoice::query()->count());
    }

    public function test_admin_can_record_lph_payment_proof(): void
    {
        Storage::fake('public');
        $project = Project::factory()->create(['status' => ProjectStatus::ACTIVE]);
        $actor = $this->adminAssignedTo($project);
        $action = app(SaveLphInvoiceAction::class);
        $action->execute($project, $actor, LphInstitute::ESQ, 'INV/LPH/002', 2_000_000, now()->addWeek()->toDateString(), UploadedFile::fake()->create('invoice.pdf', 20));

        $result = $action->recordPayment($project, $actor, now()->toDateString(), UploadedFile::fake()->image('proof.jpg'));

        $this->assertTrue($result->hasMedia('lph-payment-proof'));
        $this->assertSame('Lunas', $result->lph_invoice_status);
    }

    private function adminAssignedTo(Project $project): User
    {
        Role::findOrCreate('Admin Perusahaan', 'web');
        $actor = User::factory()->create();
        $actor->assignRole('Admin Perusahaan');
        ProjectAssignment::create([
            'project_id' => $project->id,
            'user_id' => $actor->id,
            'assignment_role' => 'Admin Perusahaan',
            'assigned_by' => $actor->id,
            'assigned_at' => now(),
        ]);

        return $actor;
    }
}
