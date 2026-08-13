<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('document_types')->where('code', 'PHOTO.PENYELIA')->exists()) {
            return;
        }

        DB::table('document_types')->insert([
            'id' => (string) Str::uuid(),
            'code' => 'PHOTO.PENYELIA',
            'name' => 'Pas Foto Penyelia',
            'category' => 'CLIENT_REQUIREMENT',
            'is_required' => false,
            'sort_order' => 13,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        $documentTypeId = DB::table('document_types')
            ->where('code', 'PHOTO.PENYELIA')
            ->value('id');

        if ($documentTypeId && ! DB::table('documents')->where('document_type_id', $documentTypeId)->exists()) {
            DB::table('document_types')->where('id', $documentTypeId)->delete();
        }
    }
};
