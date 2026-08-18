<?php

namespace Tests\Feature;

use App\Enums\AuditFindingSeverity;
use App\Enums\AuditMethod;
use App\Enums\InvoiceStatus;
use App\Enums\LeadStatus;
use App\Enums\PaymentMethod;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\SystemPreference;
use App\Filament\Resources\Clients\ClientResource;
use App\Filament\Resources\Leads\LeadResource;
use App\Support\UiText;
use Tests\TestCase;

class IndonesianDashboardMicrocopyTest extends TestCase
{
    public function test_primary_dashboard_labels_are_natural_indonesian(): void
    {
        $this->assertSame('Dasbor', app(Dashboard::class)->getTitle());
        $this->assertSame('Klien', ClientResource::getNavigationLabel());
        $this->assertSame('Calon Klien', LeadResource::getNavigationLabel());
        $this->assertSame('Preferensi Sistem', SystemPreference::getNavigationLabel());
        $this->assertSame('Akun & Keamanan', UiText::label('auth'));
        $this->assertSame('Masuk ke sistem', UiText::label('login'));
    }

    public function test_enum_values_remain_unchanged_while_their_labels_are_indonesian(): void
    {
        $this->assertSame('DRAFT', LeadStatus::DRAFT->value);
        $this->assertSame('Draf', LeadStatus::DRAFT->getLabel());
        $this->assertSame('Menjadi Klien', LeadStatus::DEAL->getLabel());
        $this->assertSame('Draf', InvoiceStatus::DRAFT->getLabel());
        $this->assertSame('Daring', AuditMethod::ONLINE->label());
        $this->assertSame('Berat', AuditFindingSeverity::MAJOR->label());
        $this->assertSame('Rekening Virtual', PaymentMethod::VIRTUAL_ACCOUNT->getLabel());
    }

    public function test_plugin_microcopy_uses_indonesian_overrides(): void
    {
        $this->assertSame('Laporan Masalah', __('bug-reports::bug-reports.navigation_label'));
        $this->assertSame('Laporkan Masalah', __('bug-reports::bug-reports.report_button'));
        $this->assertSame('Cadangan Data', __('filament-backup-monitor::backups.navigation_label'));
        $this->assertSame('Lokasi Penyimpanan', __('filament-backup-monitor::backups.columns.disk'));
    }
}
