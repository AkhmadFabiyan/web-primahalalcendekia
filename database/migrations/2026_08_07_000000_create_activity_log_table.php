<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_log', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('log_name')->nullable()->index();
            $table->text('description');
            $table->string('event')->nullable();
            $table->nullableUuidMorphs('subject', 'subject');
            $table->nullableUuidMorphs('causer', 'causer');
            
            // Custom Columns
            $table->foreignUuid('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->boolean('is_client_visible')->default(false)->index();
            $table->uuid('batch_uuid')->nullable()->index();
            
            $table->json('properties')->nullable();
            $table->json('attribute_changes')->nullable();
            $table->timestamps();
            
            $table->index(['log_name', 'event']);
        });
    }
};
