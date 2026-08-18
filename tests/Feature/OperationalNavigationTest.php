<?php

namespace Tests\Feature;

use App\Filament\Resources\AuditFindings\AuditFindingResource;
use App\Filament\Resources\AuditSchedulings\AuditSchedulingResource;
use App\Filament\Resources\DocumentSihalals\DocumentSihalalResource;
use App\Filament\Resources\Invoices\InvoiceResource;
use App\Filament\Resources\Leads\LeadResource;
use App\Filament\Resources\Plottings\PlottingResource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationalNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_operational_navigation_follows_the_workflow_order(): void
    {
        $resources = [
            LeadResource::class => 'Calon Klien',
            InvoiceResource::class => 'Penagihan & Pembayaran',
            DocumentSihalalResource::class => 'Dokumen & Sertifikasi',
            PlottingResource::class => 'Persiapan Data SIHALAL',
            AuditSchedulingResource::class => 'Penjadwalan Audit',
            AuditFindingResource::class => 'Temuan Audit',
        ];

        foreach ($resources as $resource => $label) {
            $this->assertSame('Operasional', $resource::getNavigationGroup());
            $this->assertSame($label, $resource::getNavigationLabel());
        }

        $this->assertSame(range(1, 6), array_map(
            fn (string $resource): int => $resource::getNavigationSort(),
            array_keys($resources),
        ));
    }

    public function test_operational_workspaces_use_business_labels_instead_of_the_internal_task_model(): void
    {
        $resources = [
            DocumentSihalalResource::class => 'Dokumen & Sertifikasi',
            PlottingResource::class => 'Persiapan Data SIHALAL',
            AuditSchedulingResource::class => 'Penjadwalan Audit',
            AuditFindingResource::class => 'Temuan Audit',
        ];

        foreach ($resources as $resource => $label) {
            $this->assertSame($label, $resource::getModelLabel());
            $this->assertSame($label, $resource::getPluralModelLabel());
            $this->assertStringNotContainsString('Task', $resource::getModelLabel());
        }
    }

    public function test_super_admin_can_render_every_operational_navigation_page(): void
    {
        $user = $this->userWithRole('Super Admin');

        foreach ([
            '/dashboard/leads' => 'Calon Klien',
            '/dashboard/invoices' => 'Penagihan & Pembayaran',
            '/dashboard/document-sihalal' => 'Dokumen & Sertifikasi',
            '/dashboard/plotting' => 'Persiapan Data SIHALAL',
            '/dashboard/audit-scheduling' => 'Penjadwalan Audit',
            '/dashboard/audit-findings' => 'Temuan Audit',
        ] as $uri => $label) {
            $this->actingAs($user)
                ->get($uri)
                ->assertOk()
                ->assertSee($label)
                ->assertDontSee('Task - PHC System');
        }

        $this->actingAs($user)->get('/dashboard/lph-invoice')->assertRedirect('/dashboard/document-sihalal');
        $this->actingAs($user)->get('/dashboard/certificates')->assertRedirect('/dashboard/document-sihalal');

        $this->actingAs($user)->get('/dashboard/government-invoice')->assertRedirect('/');
    }

    public function test_operational_navigation_is_scoped_by_role(): void
    {
        $this->actingAs($this->userWithRole('Finance'))
            ->get('/dashboard/invoices')->assertOk();
        $this->get('/dashboard/plotting')->assertForbidden();

        $this->actingAs($this->userWithRole('Entry'))
            ->get('/dashboard/plotting')->assertOk();
        $this->get('/dashboard/invoices')->assertForbidden();

        $this->actingAs($this->userWithRole('Admin Perusahaan'))
            ->get('/dashboard/document-sihalal')->assertOk();
        $this->get('/dashboard/lph-invoice')->assertRedirect('/dashboard/document-sihalal');
    }

    private function userWithRole(string $role): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }
}
