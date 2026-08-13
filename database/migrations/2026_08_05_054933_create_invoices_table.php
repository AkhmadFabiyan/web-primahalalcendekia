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
        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->restrictOnDelete();
            $table->string('invoice_number')->unique();
            $table->string('invoice_type')->index();
            $table->uuid('billing_group_id')->index();
            $table->string('audience');
            $table->foreignUuid('partner_id')->nullable()->constrained('partners')->restrictOnDelete();
            $table->json('billing_snapshot');
            $table->unsignedInteger('sequence');
            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount_total', 15, 2);
            $table->decimal('total', 15, 2)->storedAs('subtotal - discount_total');
            $table->string('status')->index();
            $table->timestamp('issued_at');
            $table->date('due_date')->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['project_id', 'invoice_type', 'sequence', 'audience'], 'invoice_unique_sequence');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
