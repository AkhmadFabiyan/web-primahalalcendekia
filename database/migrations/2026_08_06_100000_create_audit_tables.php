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
        if (! Schema::hasTable('audit_schedules')) {
            Schema::create('audit_schedules', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('project_id')->constrained('projects')->restrictOnDelete();
                $table->dateTime('scheduled_at');
                $table->text('location');
                $table->string('audit_method');
                $table->text('notes')->nullable();
                $table->boolean('is_current')->default(false);
                $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('audit_schedule_histories')) {
            Schema::create('audit_schedule_histories', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('audit_schedule_id')->constrained('audit_schedules')->restrictOnDelete();
                $table->foreignUuid('project_id')->constrained('projects')->restrictOnDelete();
                $table->json('previous_snapshot')->nullable();
                $table->text('reason')->nullable();
                $table->foreignUuid('changed_by')->constrained('users')->restrictOnDelete();
                $table->timestamp('created_at');
            });
        } else {
            $foreignColumns = collect(Schema::getForeignKeys('audit_schedule_histories'))
                ->flatMap(fn (array $foreignKey): array => $foreignKey['columns'])
                ->all();

            Schema::table('audit_schedule_histories', function (Blueprint $table) use ($foreignColumns) {
                if (! in_array('project_id', $foreignColumns, true)) {
                    $table->foreign('project_id')->references('id')->on('projects')->restrictOnDelete();
                }

                if (! in_array('changed_by', $foreignColumns, true)) {
                    $table->foreign('changed_by')->references('id')->on('users')->restrictOnDelete();
                }
            });
        }

        if (! Schema::hasTable('audit_checklist_items')) {
            Schema::create('audit_checklist_items', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('project_id')->constrained('projects')->restrictOnDelete();
                $table->foreignUuid('audit_schedule_id')->nullable()->constrained('audit_schedules')->restrictOnDelete();
                $table->string('stage');
                $table->string('label');
                $table->boolean('is_required')->default(false);
                $table->boolean('is_completed')->default(false);
                $table->foreignUuid('completed_by')->nullable()->constrained('users')->restrictOnDelete();
                $table->timestamp('completed_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('audit_findings')) {
            Schema::create('audit_findings', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('project_id')->constrained('projects')->restrictOnDelete();
                $table->foreignUuid('audit_schedule_id')->nullable()->constrained('audit_schedules')->restrictOnDelete();
                $table->unsignedInteger('finding_number');
                $table->string('title');
                $table->text('description');
                $table->string('category');
                $table->string('severity');
                $table->string('status');
                $table->text('corrective_action')->nullable();
                $table->date('due_date')->nullable();
                $table->foreignUuid('resolved_by')->nullable()->constrained('users')->restrictOnDelete();
                $table->timestamp('resolved_at')->nullable();
                $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
                $table->timestamps();
                $table->softDeletes();

                $table->unique(['project_id', 'finding_number'], 'audit_findings_unique_project_number');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_findings');
        Schema::dropIfExists('audit_checklist_items');
        Schema::dropIfExists('audit_schedule_histories');
        Schema::dropIfExists('audit_schedules');
    }
};
