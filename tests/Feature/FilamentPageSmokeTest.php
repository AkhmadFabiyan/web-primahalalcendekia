<?php

namespace Tests\Feature;

use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Filament\Resources\Invoices\Tables\InvoiceTableState;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class FilamentPageSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_pages_render_without_runtime_errors(): void
    {
        Role::findOrCreate('Super Admin');
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        foreach ([
            '/dashboard',
            '/dashboard/clients',
            '/dashboard/leads',
            '/dashboard/invoices',
            '/dashboard/payment-verifications',
            '/dashboard/document-sihalal',
            '/dashboard/plotting',
            '/dashboard/audit-scheduling',
            '/dashboard/audit-findings',
            '/dashboard/projects',
            '/dashboard/reports',
            '/dashboard/settings/document-types',
            '/dashboard/system-preference',
            '/dashboard/notification',
            '/dashboard/users',
        ] as $uri) {
            $this->actingAs($user)
                ->get($uri)
                ->assertOk();
        }

        $this->actingAs($user)->get('/dashboard/lph-invoice')->assertRedirect('/dashboard/document-sihalal');
        $this->actingAs($user)->get('/dashboard/certificates')->assertRedirect('/dashboard/document-sihalal');
    }

    public function test_dashboard_uses_the_internal_prima_halal_cendekia_brand(): void
    {
        Role::findOrCreate('Super Admin');
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->get('/dashboard');

        $response
            ->assertOk()
            ->assertSee('Prima Halal Cendekia')
            ->assertSee('images/logo.png')
            ->assertSee('phc-brand-lockup')
            ->assertSee('phc-brand-mark')
            ->assertSee('phc-brand-accent');

        $this->assertMatchesRegularExpression(
            '/<title>\s*Dasbor\s*-\s*Prima Halal Cendekia\s*<\/title>/',
            $response->getContent(),
        );
    }

    public function test_lead_page_displays_the_compact_business_flow_columns_in_order(): void
    {
        Role::findOrCreate('Marketing');
        $user = User::factory()->create();
        $user->assignRole('Marketing');

        $this->actingAs($user)
            ->get('/dashboard/leads')
            ->assertOk()
            ->assertSeeInOrder([
                'No.',
                'Tanggal Masuk',
                'ID Klien',
                'Nama Perusahaan',
                'Layanan',
                'Tipe Klien',
                'Tim Marketing',
                'Formulir Pendaftaran',
                'Nominal Klien',
                'Invoice Aktivasi',
                'Tanggal Pembayaran',
                'Status Lead',
            ])
            ->assertDontSee('ID Calon Klien')
            ->assertDontSee('Nomor HP Penanggung Jawab');
    }

    public function test_authorized_user_can_render_invoice_pdf(): void
    {
        Role::findOrCreate('Super Admin');
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $project = Project::factory()->create();
        $invoice = Invoice::create([
            'project_id' => $project->id,
            'invoice_number' => 'INV/PHC/2026/000001',
            'invoice_type' => InvoiceType::ACTIVATION,
            'billing_group_id' => Str::uuid(),
            'audience' => InvoiceAudience::CLIENT,
            'billing_snapshot' => [
                'company_name' => $project->client->company_name,
                'address' => $project->client->address,
                'pic_name' => $project->client->pic_name,
                'pic_phone' => $project->client->pic_phone,
            ],
            'sequence' => 1,
            'subtotal' => 1_000_000,
            'discount_total' => 0,
            'status' => InvoiceStatus::PUBLISHED,
            'issued_at' => now(),
            'due_date' => now()->addDays(7),
        ]);

        $this->actingAs($user)
            ->get(route('invoice.print', $invoice))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_government_invoice_uses_uploaded_file_and_cannot_be_generated_as_pdf(): void
    {
        Role::findOrCreate('Super Admin');
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $project = Project::factory()->create();
        $invoice = Invoice::create([
            'project_id' => $project->id,
            'invoice_number' => 'BPJPH/2026/000001',
            'invoice_type' => InvoiceType::GOVERNMENT,
            'billing_group_id' => Str::uuid(),
            'audience' => InvoiceAudience::GOVERNMENT,
            'billing_snapshot' => ['issuer_name' => 'BPJPH', 'issuer_type' => 'GOVERNMENT'],
            'sequence' => 1,
            'subtotal' => 1_000_000,
            'discount_total' => 0,
            'status' => InvoiceStatus::PUBLISHED,
            'issued_at' => now(),
            'due_date' => now()->addDays(7),
        ]);

        $this->assertFalse(InvoiceTableState::isDownloadable($invoice));

        $this->actingAs($user)
            ->get(route('invoice.print', $invoice))
            ->assertNotFound();
    }

    public function test_operational_workspace_is_scoped_by_role_and_legacy_routes_are_gone(): void
    {
        Role::findOrCreate('Admin Perusahaan');
        $user = User::factory()->create();
        $user->assignRole('Admin Perusahaan');

        $this->actingAs($user)
            ->get('/dashboard/document-sihalal')
            ->assertOk();

        $this->actingAs($user)
            ->get('/dashboard/plotting')
            ->assertForbidden();

        $this->actingAs($user)
            ->get('/tasks/document-upload')
            ->assertRedirect('/');

        $this->actingAs($user)
            ->get('/payments/transactions')
            ->assertRedirect('/');

        $this->actingAs($user)
            ->get('/workspace/payment-follow-up')
            ->assertRedirect('/');
    }
}
