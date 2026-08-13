<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolePermissionSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_roles_receive_their_required_shield_permissions(): void
    {
        Permission::findOrCreate('View:Dashboard', 'web');
        Permission::findOrCreate('ViewAny:Task', 'web');
        Permission::findOrCreate('View:Task', 'web');
        Permission::findOrCreate('Update:Task', 'web');

        $this->seed(RolePermissionSeeder::class);

        $this->assertTrue(Role::findByName('Marketing')->hasPermissionTo('Manage:Leads'));
        $this->assertTrue(Role::findByName('Finance')->hasPermissionTo('Verify:Payments'));
        $this->assertTrue(Role::findByName('Entry')->hasPermissionTo('Manage:Plotting'));
        $this->assertTrue(Role::findByName('SPV Entry')->hasPermissionTo('Review:Entry'));
        $this->assertTrue(Role::findByName('Pendamping Auditor')->hasPermissionTo('Manage:AuditScheduling'));
        $this->assertTrue(Role::findByName('Auditor')->hasPermissionTo('Review:Audit'));
        $this->assertTrue(Role::findByName('Admin Perusahaan')->hasPermissionTo('Manage:Certificates'));
        $this->assertTrue(Role::findByName('Direktur')->hasPermissionTo('Monitor:Operations'));
        $this->assertTrue(Role::findByName('Klien')->hasPermissionTo('Access:ClientPortal'));
        $this->assertTrue(Role::findByName('Super Admin')->hasPermissionTo('Override:Workflow'));

        $this->assertFalse(Role::findByName('Marketing')->hasPermissionTo('Verify:Payments'));
        $this->assertFalse(Role::findByName('Auditor')->hasPermissionTo('Manage:Invoices'));
        $this->assertFalse(Role::findByName('Klien')->hasPermissionTo('Access:OperationalDashboard'));
    }
}
