<?php

namespace Tests\Feature;

use App\Enums\ClientType;
use App\Enums\LeadStatus;
use App\Enums\PackageType;
use App\Enums\PaymentScheme;
use App\Enums\ServiceType;
use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Models\Lead;
use App\Models\User;
use App\Support\DateFormat;
use Database\Seeders\RolePermissionSeeder;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class DateDisplayFormatTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_date_displays_use_indonesian_day_date_month_and_year(): void
    {
        $this->assertSame('Rabu, 12 Agustus 2026', DateFormat::date(Carbon::parse('2026-08-12')));
        $this->assertSame('Rabu, 12 Agustus 2026 14:30', DateFormat::dateTime(Carbon::parse('2026-08-12 14:30:00')));
        $this->assertSame(DateFormat::DATE, DatePicker::make('tanggal')->getDisplayFormat());
        $this->assertSame(DateFormat::DATE_TIME, DateTimePicker::make('waktu')->getDisplayFormat());

        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $lead = Lead::query()->create([
            'company_name' => 'Uji Format Tanggal',
            'pic_name' => 'PIC',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 1_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'marketing_id' => $user->id,
            'status' => LeadStatus::DRAFT,
        ]);
        $lead->forceFill([
            'created_at' => Carbon::parse('2026-08-12 14:30:00'),
            'updated_at' => Carbon::parse('2026-08-12 14:30:00'),
        ])->saveQuietly();

        Livewire::actingAs($user)
            ->test(ListLeads::class)
            ->assertSee('Rabu, 12 Agustus 2026 14:30');
    }
}
