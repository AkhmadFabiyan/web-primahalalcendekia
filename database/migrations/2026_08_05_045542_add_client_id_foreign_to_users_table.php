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
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
            // Optional: The documentation mentions unique `users.client_id` for ensuring one user per client,
            // but wait, "Setiap User dengan Role Klien wajib terhubung ke tepat satu Client" and "1 Client -> 1 User Klien".
            // The instruction says "Tambahkan juga unique constraint users.client_id pada migration forward tersebut."
            $table->unique('client_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropUnique(['client_id']);
        });
    }
};
