<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['leads', 'clients'] as $tableName) {
            if (Schema::hasColumn($tableName, 'parent_entity_name') && ! Schema::hasColumn($tableName, 'foundation_name')) {
                Schema::table($tableName, fn (Blueprint $table) => $table->renameColumn('parent_entity_name', 'foundation_name'));
            }

            foreach (['name', 'phone', 'email', 'education'] as $suffix) {
                $old = 'supervisor_'.$suffix;
                $new = 'penyelia_'.$suffix;
                if (Schema::hasColumn($tableName, $old) && ! Schema::hasColumn($tableName, $new)) {
                    Schema::table($tableName, fn (Blueprint $table) => $table->renameColumn($old, $new));
                }
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName): void {
                if (! Schema::hasColumn($tableName, 'owner_name')) {
                    $table->string('owner_name')->nullable();
                }
                if (! Schema::hasColumn($tableName, 'owner_phone')) {
                    $table->string('owner_phone')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        // Nama lama tidak dikembalikan karena kontrak docs menggunakan foundation/penyelia.
    }
};
