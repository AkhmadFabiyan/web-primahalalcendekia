<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('form_token')->nullable()->unique()->after('id');
            $table->string('form_status')->nullable()->after('form_token');
            $table->string('foundation_name')->nullable();
            $table->string('slhs_status')->nullable();
            $table->string('nib')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('owner_phone')->nullable();
            $table->string('penyelia_name')->nullable();
            $table->string('penyelia_phone')->nullable();
            $table->string('penyelia_email')->nullable();
            $table->string('penyelia_education')->nullable();
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->string('foundation_name')->nullable();
            $table->string('slhs_status')->nullable();
            $table->string('nib')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('owner_phone')->nullable();
            $table->string('penyelia_name')->nullable();
            $table->string('penyelia_phone')->nullable();
            $table->string('penyelia_email')->nullable();
            $table->string('penyelia_education')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn([
                'form_token', 'form_status', 'foundation_name', 'slhs_status', 'nib',
                'owner_name', 'owner_phone', 'penyelia_name', 'penyelia_phone',
                'penyelia_email', 'penyelia_education'
            ]);
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'foundation_name', 'slhs_status', 'nib', 'owner_name', 'owner_phone',
                'penyelia_name', 'penyelia_phone', 'penyelia_email', 'penyelia_education'
            ]);
        });
    }
};
