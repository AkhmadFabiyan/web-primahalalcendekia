<?php

namespace Tests\Feature;

use App\Filament\Pages\Reports;
use App\Filament\Resources\Clients\ClientResource;
use App\Filament\Resources\Leads\LeadResource;
use App\Models\Client;
use App\Models\Lead;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleNavigationAccessTest extends TestCase
{
    use RefreshDatabase;

    private const INTERNAL_ROLES = [
        'Super Admin',
        'Direktur',
        'Manager Operasional',
        'Marketing',
        'Finance',
        'Entry',
        'SPV Entry',
        'Pendamping Auditor',
        'Auditor',
        'Admin Perusahaan',
    ];

    public function test_every_internal_employee_can_access_clients_but_client_role_cannot(): void
    {
        foreach (self::INTERNAL_ROLES as $roleName) {
            $this->actingAs($this->userWithRole($roleName));

            $this->assertTrue(ClientResource::canViewAny(), "Role {$roleName} harus dapat melihat menu Klien.");
        }

        $this->actingAs($this->userWithRole('Klien'));

        $this->assertFalse(ClientResource::canViewAny());
    }

    public function test_only_super_admin_and_company_admin_can_edit_clients(): void
    {
        $client = Client::factory()->create();

        foreach (self::INTERNAL_ROLES as $roleName) {
            $this->actingAs($this->userWithRole($roleName));

            $expected = in_array($roleName, ['Super Admin', 'Admin Perusahaan'], true);
            $this->assertSame($expected, ClientResource::canEdit($client), "Hak edit Klien untuk {$roleName} tidak sesuai brief.");
        }
    }

    public function test_leads_are_managed_by_marketing_and_monitored_read_only_by_management(): void
    {
        foreach (['Super Admin', 'Marketing', 'Direktur', 'Manager Operasional'] as $roleName) {
            $this->actingAs($user = $this->userWithRole($roleName));

            $this->assertTrue($user->can('viewAny', Lead::class));
            $this->assertSame(
                in_array($roleName, ['Super Admin', 'Marketing'], true),
                $user->can('create', Lead::class),
            );
        }

        foreach (['Finance', 'Entry', 'SPV Entry', 'Pendamping Auditor', 'Auditor', 'Admin Perusahaan', 'Klien'] as $roleName) {
            $this->actingAs($user = $this->userWithRole($roleName));

            $this->assertFalse($user->can('viewAny', Lead::class));
        }

        $this->actingAs($this->userWithRole('Direktur'));
        $this->assertTrue(LeadResource::canViewAny());
    }

    public function test_reports_are_only_available_to_management(): void
    {
        foreach (['Super Admin', 'Direktur', 'Manager Operasional'] as $roleName) {
            $user = $this->userWithRole($roleName);
            $this->actingAs($user);

            $this->assertTrue(Reports::canAccess());
            $this->get('/dashboard/reports')->assertOk();
        }

        foreach (['Marketing', 'Finance', 'Entry', 'SPV Entry', 'Pendamping Auditor', 'Auditor', 'Admin Perusahaan', 'Klien'] as $roleName) {
            $this->actingAs($this->userWithRole($roleName));

            $this->assertFalse(Reports::canAccess());
        }
    }

    public function test_role_management_is_exclusive_to_super_admin(): void
    {
        $role = Role::findOrCreate('Marketing');

        foreach (self::INTERNAL_ROLES as $roleName) {
            $this->actingAs($user = $this->userWithRole($roleName));
            $expected = $roleName === 'Super Admin';

            $this->assertSame($expected, $user->can('viewAny', Role::class));
            $this->assertSame($expected, $user->can('view', $role));
            $this->assertSame($expected, $user->can('update', $role));
        }

        $this->actingAs($this->userWithRole('Marketing'))
            ->get('/dashboard/shield/roles')
            ->assertForbidden();
    }

    private function userWithRole(string $roleName): User
    {
        Role::findOrCreate($roleName);
        $user = User::factory()->create();
        $user->assignRole($roleName);

        return $user;
    }
}
