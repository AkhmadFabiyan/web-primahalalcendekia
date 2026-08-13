<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plotting_materials', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->restrictOnDelete();
            $table->string('name_brand');
            $table->string('material_type');
            $table->string('producer');
            $table->string('supplier');
            $table->string('halal_certificate_issuer')->nullable();
            $table->string('halal_certificate_number')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['project_id', 'deleted_at']);
        });

        Schema::create('plotting_menus', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->restrictOnDelete();
            $table->string('menu');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['project_id', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plotting_menus');
        Schema::dropIfExists('plotting_materials');
    }
};
