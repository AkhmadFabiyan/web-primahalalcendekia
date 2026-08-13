<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DocumentTypeSeeder extends Seeder
{
    /** @var array<string, string> */
    private const REQUIRED_TYPES = [
        'NIB' => 'Nomor Induk Berusaha',
        'KTP.M' => 'KTP Mitra',
        'KTP.P' => 'KTP Penyelia',
        'DD' => 'Daftar Dokumen',
        'SO' => 'Surat Otorisasi',
        'PM' => 'Proses Manufaktur',
        'BAHAN' => 'Daftar Bahan',
        'MENU' => 'Daftar Menu / Produk',
        'SH.A' => 'Surat Halal A',
        'SH.D' => 'Surat Halal D',
        'SH.T' => 'Surat Halal T',
        'SLHS' => 'Sertifikat Laik Higienis Sanitasi',
    ];

    /** @var array<string, string> */
    private const AUDIT_EVIDENCE_TYPES = [
        'AUDIT.PHOTO' => 'Foto Audit',
        'AUDIT.MINUTES' => 'Berita Acara Audit',
        'AUDIT.FORM' => 'Form Audit',
        'AUDIT.SUPPORTING' => 'Dokumen Pendukung Audit',
    ];

    /** @var array<string, string> */
    private const OPTIONAL_CLIENT_TYPES = [
        'PHOTO.PENYELIA' => 'Pas Foto Penyelia',
    ];

    public function run(): void
    {
        $sortOrder = 1;

        foreach (self::REQUIRED_TYPES as $code => $name) {
            $this->upsertType($code, $name, 'CLIENT_REQUIREMENT', true, $sortOrder);
            $sortOrder++;
        }

        foreach (self::OPTIONAL_CLIENT_TYPES as $code => $name) {
            $this->upsertType($code, $name, 'CLIENT_REQUIREMENT', false, $sortOrder);
            $sortOrder++;
        }

        foreach (self::AUDIT_EVIDENCE_TYPES as $code => $name) {
            $this->upsertType($code, $name, 'AUDIT_EVIDENCE', false, $sortOrder);
            $sortOrder++;
        }
    }

    private function upsertType(
        string $code,
        string $name,
        string $category,
        bool $isRequired,
        int $sortOrder,
    ): void {
        $existingId = DB::table('document_types')->where('code', $code)->value('id');
        $attributes = [
            'name' => $name,
            'category' => $category,
            'is_required' => $isRequired,
            'sort_order' => $sortOrder,
            'is_active' => true,
            'updated_at' => now(),
        ];

        if ($existingId) {
            DB::table('document_types')->where('id', $existingId)->update($attributes);

            return;
        }

        DB::table('document_types')->insert([
            'id' => Str::uuid()->toString(),
            'code' => $code,
            ...$attributes,
            'created_at' => now(),
        ]);
    }
}
