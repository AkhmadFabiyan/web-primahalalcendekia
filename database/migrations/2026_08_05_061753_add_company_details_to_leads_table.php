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
            $table->string('company_type')->after('company_name')->nullable();
            $table->string('city')->after('address')->nullable();
            $table->string('province')->after('city')->nullable();
            $table->string('postal_code')->after('province')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['company_type', 'city', 'province', 'postal_code']);
        });
    }
};
