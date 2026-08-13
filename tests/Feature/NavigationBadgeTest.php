<?php

namespace Tests\Feature;

use App\Enums\ClientType;
use App\Enums\FinancialDirection;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\LeadStatus;
use App\Enums\PackageType;
use App\Enums\PaymentScheme;
use App\Enums\ProjectStatus;
use App\Enums\ServiceType;
use App\Enums\TaskStatus;
use App\Filament\Resources\DocumentSihalals\DocumentSihalalResource;
use App\Filament\Resources\Invoices\InvoiceResource;
use App\Filament\Resources\Leads\LeadResource;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class NavigationBadgeTest extends TestCase
{
    use RefreshDatabase;

    public function test_operational_badge_counts_unique_unfinished_projects_and_keeps_zero(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $this->actingAs($user);

        $project = Project::factory()->create(['status' => ProjectStatus::ACTIVE]);
        $todo = Task::factory()->create([
            'project_id' => $project->id,
            'status' => TaskStatus::TODO,
        ]);
        $inProgress = Task::factory()->create([
            'project_id' => $project->id,
            'status' => TaskStatus::IN_PROGRESS,
            'assigned_to' => $user->id,
        ]);
        Task::factory()->create(['status' => TaskStatus::COMPLETED]);
        Task::factory()->create([
            'project_id' => Project::factory()->create(['status' => ProjectStatus::COMPLETED])->id,
            'status' => TaskStatus::TODO,
        ]);

        $this->assertSame('1', DocumentSihalalResource::getNavigationBadge());

        $todo->update(['status' => TaskStatus::COMPLETED]);
        $inProgress->update(['status' => TaskStatus::COMPLETED]);

        $this->assertSame('0', DocumentSihalalResource::getNavigationBadge());
    }

    public function test_invoice_badge_counts_unfinished_leads_once_and_keeps_zero(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $this->actingAs($user);

        $lead = Lead::query()->create([
            'company_name' => 'Usaha Badge Invoice',
            'pic_name' => 'PIC Badge',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 10_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'marketing_id' => $user->id,
            'status' => LeadStatus::DRAFT,
        ]);

        $this->assertSame('1', InvoiceResource::getNavigationBadge());

        $lead->invoices()->update(['status' => InvoiceStatus::PAID->value]);

        $this->assertSame('0', InvoiceResource::getNavigationBadge());

        $project = Project::factory()->create(['status' => ProjectStatus::WAITING_CERTIFICATE]);
        $lead->invoices()->firstOrFail()->update(['project_id' => $project->id]);
        $governmentInvoice = Invoice::create([
            'project_id' => $project->id,
            'invoice_number' => 'BPJPH-BADGE-001',
            'invoice_type' => InvoiceType::GOVERNMENT,
            'billing_group_id' => Str::uuid(),
            'audience' => InvoiceAudience::GOVERNMENT,
            'financial_direction' => FinancialDirection::PAYABLE,
            'billing_snapshot' => ['issuer_name' => 'BPJPH', 'issuer_type' => 'GOVERNMENT'],
            'sequence' => 1,
            'subtotal' => 1_000_000,
            'discount_total' => 0,
            'status' => InvoiceStatus::PUBLISHED,
            'issued_at' => now(),
            'due_date' => now()->addWeek(),
        ]);

        $this->assertSame('1', InvoiceResource::getNavigationBadge());

        $governmentInvoice->update(['status' => InvoiceStatus::PAID, 'paid_at' => now()]);

        $this->assertSame('0', InvoiceResource::getNavigationBadge());
    }

    public function test_lead_badge_counts_only_draft_leads_visible_to_the_user_and_keeps_zero(): void
    {
        $marketing = User::factory()->create();
        $marketing->assignRole('Marketing');
        $otherMarketing = User::factory()->create();
        $this->actingAs($marketing);

        $makeLead = static fn (User $owner, LeadStatus $status, string $company): Lead => Lead::query()->create([
            'company_name' => $company,
            'pic_name' => 'PIC '.$company,
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 10_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'marketing_id' => $owner->id,
            'status' => $status,
        ]);

        $draft = $makeLead($marketing, LeadStatus::DRAFT, 'Lead Aktif');
        $makeLead($marketing, LeadStatus::DEAL, 'Lead Deal');
        $makeLead($marketing, LeadStatus::CANCELLED, 'Lead Batal');
        $makeLead($otherMarketing, LeadStatus::DRAFT, 'Lead Marketing Lain');

        $this->assertSame('1', LeadResource::getNavigationBadge());

        $draft->update(['status' => LeadStatus::DEAL]);

        $this->assertSame('0', LeadResource::getNavigationBadge());
    }
}
