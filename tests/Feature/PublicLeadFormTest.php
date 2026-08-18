<?php

namespace Tests\Feature;

use App\Enums\ClientType;
use App\Enums\LeadStatus;
use App\Enums\PackageType;
use App\Enums\PaymentScheme;
use App\Enums\ServiceType;
use App\Livewire\PublicLeadForm;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PublicLeadFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_lead_form_renders_after_schema_is_extracted(): void
    {
        $lead = Lead::query()->create([
            'company_name' => 'Usaha Publik',
            'pic_name' => 'PIC Publik',
            'pic_phone' => '081234567890',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 10_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'marketing_id' => User::factory()->create()->id,
            'status' => LeadStatus::DRAFT,
        ]);

        $this->get(route('public.lead.form', $lead->form_token))
            ->assertOk()
            ->assertSee('Jenis Pengajuan')
            ->assertSee('Kirim Form')
            ->assertSee('Foto KTP (lampirkan)')
            ->assertSee('Foto 3x4 Berlatar Merah (lampirkan)')
            ->assertDontSee('input[type="file"]:not([class*="filepond"])', false);
    }

    public function test_cancelled_lead_public_form_is_no_longer_accessible(): void
    {
        $lead = Lead::query()->create([
            'company_name' => 'Usaha Batal',
            'pic_name' => 'PIC Batal',
            'pic_phone' => '081234567890',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 10_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'marketing_id' => User::factory()->create()->id,
            'status' => LeadStatus::CANCELLED,
        ]);

        $this->get(route('public.lead.form', $lead->form_token))
            ->assertForbidden();
    }

    public function test_existing_sppg_data_reopens_the_sppg_form_variant(): void
    {
        $lead = Lead::query()->create([
            'company_name' => 'Dapur Publik',
            'foundation_name' => 'Yayasan Publik',
            'pic_name' => 'PIC Publik',
            'pic_phone' => '081234567890',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 10_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'marketing_id' => User::factory()->create()->id,
            'status' => LeadStatus::DRAFT,
        ]);

        Livewire::test(PublicLeadForm::class, ['token' => $lead->form_token])
            ->assertSet('data.pengajuan', 'SPPG/Dapur MBG');
    }

    public function test_public_form_saves_every_required_file_upload(): void
    {
        Storage::fake('public');
        $lead = Lead::query()->create([
            'company_name' => 'Usaha Upload Publik',
            'pic_name' => 'PIC Publik',
            'pic_phone' => '081234567890',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 10_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'marketing_id' => User::factory()->create()->id,
            'status' => LeadStatus::DRAFT,
        ]);

        Livewire::test(PublicLeadForm::class, ['token' => $lead->form_token])
            ->fillForm([
                'pengajuan' => 'Reguler',
                'company_name' => 'Usaha Upload Publik',
                'pic_name' => 'PIC Dokumen',
                'pic_phone' => '081234567890',
                'owner_name' => 'Pemilik Usaha',
                'owner_phone' => '081298765432',
                'province' => 'Jawa Barat',
                'city' => 'Bandung',
                'address' => 'Jalan Pengujian',
                'postal_code' => '40111',
                'owner_ktp' => [UploadedFile::fake()->image('ktp-pemilik.jpg')],
                'nib' => [UploadedFile::fake()->create('nib.pdf', 100, 'application/pdf')],
                'penyelia_email' => 'penyelia@example.test',
                'penyelia_name' => 'Penyelia Halal',
                'penyelia_phone' => '081211112222',
                'penyelia_education' => 'D3',
                'penyelia_ktp' => [UploadedFile::fake()->image('ktp-penyelia.jpg')],
                'penyelia_photo' => [UploadedFile::fake()->image('foto-penyelia.jpg')],
            ])
            ->call('submit')
            ->assertHasNoFormErrors();

        $lead->refresh();
        $this->assertSame('SUBMITTED', $lead->form_status);
        $this->assertCount(1, $lead->getMedia('owner_ktp'));
        $this->assertCount(1, $lead->getMedia('nib'));
        $this->assertCount(1, $lead->getMedia('penyelia_ktp'));
        $this->assertCount(1, $lead->getMedia('penyelia_photo'));
    }
}
