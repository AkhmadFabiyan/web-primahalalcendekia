<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure roles exist
        Role::findOrCreate('Klien');
        Role::findOrCreate('Super Admin');
        Role::findOrCreate('Entry');
    }

    public function test_klien_can_access_dashboard_and_is_redirected_from_other_pages()
    {
        $klien = User::factory()->create();
        $klien->assignRole('Klien');

        // Can access dashboard
        $response = $this->actingAs($klien)->get('/dashboard');
        $response->assertStatus(200);

        // Redirected from other pages
        $response = $this->actingAs($klien)->get('/dashboard/clients');
        $response->assertForbidden();
    }

    public function test_super_admin_can_access_all_pages()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Super Admin');

        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertStatus(200);

        $this->actingAs($admin)->get('/dashboard/clients')->assertOk();
    }
}
