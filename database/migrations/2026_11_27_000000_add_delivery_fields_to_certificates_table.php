<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->string('delivery_status')->default('NOT_PROCESSED')->index();
            $table->string('courier')->nullable();
            $table->string('tracking_number')->nullable();
            $table->timestamp('delivery_updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropIndex(['delivery_status']);
            $table->dropColumn(['delivery_status', 'courier', 'tracking_number', 'delivery_updated_at']);
        });
    }
};
