<?php

namespace Tests\Feature;

use App\Filament\Concerns\HasWorkspacePageStructure;
use App\Filament\Resources\AuditFindings\Pages\ListAuditFindings;
use App\Filament\Resources\AuditSchedulings\Pages\ListAuditSchedulings;
use App\Filament\Resources\DocumentSihalals\DocumentSihalalResource;
use App\Filament\Resources\DocumentSihalals\Pages\ListDocumentSihalals;
use App\Filament\Resources\Invoices\InvoiceResource;
use App\Filament\Resources\Invoices\Pages\ListInvoices;
use App\Filament\Resources\Leads\LeadResource;
use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Filament\Resources\Plottings\Pages\ListPlottings;
use App\Filament\Widgets\WorkspaceSummaryWidget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WorkspacePageStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_operational_workspace_pages_use_the_same_page_structure(): void
    {
        foreach ([
            ListLeads::class,
            ListInvoices::class,
            ListDocumentSihalals::class,
            ListPlottings::class,
            ListAuditSchedulings::class,
            ListAuditFindings::class,
        ] as $page) {
            $this->assertContains(
                HasWorkspacePageStructure::class,
                class_uses_recursive($page),
                $page.' belum memakai struktur workspace yang konsisten.',
            );
        }
    }

    public function test_workspace_summaries_render_for_each_operational_data_type(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        Livewire::actingAs($user)
            ->test(WorkspaceSummaryWidget::class, [
                'resourceClass' => LeadResource::class,
                'summaryType' => 'leads',
            ])
            ->assertSee('Total Calon Klien')
            ->assertSee('Perlu Ditindaklanjuti');

        Livewire::actingAs($user)
            ->test(WorkspaceSummaryWidget::class, [
                'resourceClass' => InvoiceResource::class,
                'summaryType' => 'invoices',
            ])
            ->assertSee('Total Penagihan')
            ->assertSee('Menunggu Pembayaran');

        Livewire::actingAs($user)
            ->test(WorkspaceSummaryWidget::class, [
                'resourceClass' => DocumentSihalalResource::class,
                'summaryType' => 'tasks',
            ])
            ->assertSee('Total Pekerjaan')
            ->assertSee('Melewati Tenggat');
    }
}
