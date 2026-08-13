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
            $table->string('company_type')->nullable()->change();
            $table->string('business_sector')->nullable()->change();
            $table->text('address')->nullable()->change();
            $table->string('city')->nullable()->change();
            $table->string('province')->nullable()->change();
            $table->string('postal_code')->nullable()->change();
            $table->string('pic_phone')->nullable()->change();
            $table->string('pic_email')->nullable()->change();
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->string('company_type')->nullable()->change();
            $table->string('business_sector')->nullable()->change();
            $table->text('address')->nullable()->change();
            $table->string('city')->nullable()->change();
            $table->string('province')->nullable()->change();
            $table->string('postal_code')->nullable()->change();
            $table->string('pic_phone')->nullable()->change();
            $table->string('pic_email')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('company_type')->nullable(false)->change();
            $table->string('business_sector')->nullable(false)->change();
            $table->text('address')->nullable(false)->change();
            $table->string('city')->nullable(false)->change();
            $table->string('province')->nullable(false)->change();
            $table->string('postal_code')->nullable(false)->change();
            $table->string('pic_phone')->nullable(false)->change();
            $table->string('pic_email')->nullable(false)->change();
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->string('company_type')->nullable(false)->change();
            $table->string('business_sector')->nullable(false)->change();
            $table->text('address')->nullable(false)->change();
            $table->string('city')->nullable(false)->change();
            $table->string('province')->nullable(false)->change();
            $table->string('postal_code')->nullable(false)->change();
            $table->string('pic_phone')->nullable(false)->change();
            $table->string('pic_email')->nullable(false)->change();
        });
    }
};
