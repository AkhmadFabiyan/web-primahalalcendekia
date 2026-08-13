<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            $table->string('lph_invoice_issuer')->nullable()->after('installment_count');
            $table->string('lph_invoice_number')->nullable()->index()->after('lph_invoice_issuer');
            $table->decimal('lph_invoice_amount', 15, 2)->nullable()->after('lph_invoice_number');
            $table->date('lph_invoice_due_date')->nullable()->after('lph_invoice_amount');
            $table->timestamp('lph_invoice_paid_at')->nullable()->after('lph_invoice_due_date');
            $table->foreignUuid('lph_invoice_recorded_by')
                ->nullable()
                ->after('lph_invoice_paid_at')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            $table->dropForeign(['lph_invoice_recorded_by']);
            $table->dropIndex(['lph_invoice_number']);
            $table->dropColumn([
                'lph_invoice_issuer',
                'lph_invoice_number',
                'lph_invoice_amount',
                'lph_invoice_due_date',
                'lph_invoice_paid_at',
                'lph_invoice_recorded_by',
            ]);
        });
    }
};
