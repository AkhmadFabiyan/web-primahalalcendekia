<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('payments')->whereNull('payment_method')->update(['payment_method' => 'BANK_TRANSFER']);

        DB::table('payments')->whereNull('payment_number')->orderBy('created_at')->each(function ($payment) {
            DB::table('payments')->where('id', $payment->id)->update([
                'payment_number' => 'LEGACY/'.strtoupper(str_replace('-', '', $payment->id)),
            ]);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('payment_number')->nullable(false)->change();
            $table->string('payment_method')->default('BANK_TRANSFER')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('payment_number')->nullable()->change();
            $table->string('payment_method')->nullable()->default(null)->change();
        });
    }
};
