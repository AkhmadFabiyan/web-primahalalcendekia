<?php

namespace Tests\Feature;

use Database\Seeders\DocumentTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DocumentTypeSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_seeds_the_twelve_required_client_document_types_in_workflow_order(): void
    {
        $this->seed(DocumentTypeSeeder::class);

        $documentTypes = DB::table('document_types')
            ->where('category', 'CLIENT_REQUIREMENT')
            ->where('is_required', true)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['code', 'name']);

        $this->assertSame([
            'NIB',
            'KTP.M',
            'KTP.P',
            'DD',
            'SO',
            'PM',
            'BAHAN',
            'MENU',
            'SH.A',
            'SH.D',
            'SH.T',
            'SLHS',
        ], $documentTypes->pluck('code')->all());

        $this->assertSame([
            'Nomor Induk Berusaha',
            'KTP Mitra',
            'KTP Penyelia',
            'Daftar Dokumen',
            'Surat Otorisasi',
            'Proses Manufaktur',
            'Daftar Bahan',
            'Daftar Menu / Produk',
            'Surat Halal A',
            'Surat Halal D',
            'Surat Halal T',
            'Sertifikat Laik Higienis Sanitasi',
        ], $documentTypes->pluck('name')->all());
    }

    public function test_it_seeds_the_optional_audit_evidence_document_types(): void
    {
        $this->seed(DocumentTypeSeeder::class);

        $documentTypes = DB::table('document_types')
            ->where('category', 'AUDIT_EVIDENCE')
            ->where('is_required', false)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->pluck('name', 'code');

        $this->assertSame([
            'AUDIT.PHOTO' => 'Foto Audit',
            'AUDIT.MINUTES' => 'Berita Acara Audit',
            'AUDIT.FORM' => 'Form Audit',
            'AUDIT.SUPPORTING' => 'Dokumen Pendukung Audit',
        ], $documentTypes->all());
    }

    public function test_it_seeds_the_optional_public_form_document_type(): void
    {
        $this->seed(DocumentTypeSeeder::class);

        $this->assertDatabaseHas('document_types', [
            'code' => 'PHOTO.PENYELIA',
            'name' => 'Pas Foto Penyelia',
            'category' => 'CLIENT_REQUIREMENT',
            'is_required' => false,
            'is_active' => true,
        ]);
    }
}
