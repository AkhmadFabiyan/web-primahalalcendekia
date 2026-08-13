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
        Schema::create('leads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('company_name')->index();
            $table->string('business_sector');
            $table->text('address');
            $table->string('pic_name');
            $table->string('pic_phone');
            $table->string('pic_email');

            $table->string('client_type')->index();
            $table->foreignUuid('partner_id')->nullable()->constrained('partners')->nullOnDelete();
            $table->string('partner_name')->nullable();
            $table->string('partner_pic_name')->nullable();
            $table->string('partner_phone')->nullable();
            $table->string('partner_email')->nullable();

            $table->string('service_type');
            $table->string('package_type');
            $table->decimal('client_nominal', 15, 2);
            $table->decimal('partner_nominal', 15, 2)->nullable();

            $table->string('payment_scheme');
            $table->unsignedInteger('installment_count');

            $table->foreignUuid('marketing_id')->constrained('users')->cascadeOnDelete();
            $table->string('status')->index();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
