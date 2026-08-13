<?php

use App\Models\Activity;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_log', function (Blueprint $table): void {
            $table->string('log_code')->nullable()->after('id');
        });

        Activity::query()
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->each(function (Activity $activity, int $index): void {
                $activity->forceFill([
                    'log_code' => sprintf('LOG-%04d', $index + 1),
                    'project_id' => $activity->project_id ?: $activity->resolveProjectId(),
                ])->saveQuietly();
            });

        Schema::table('activity_log', function (Blueprint $table): void {
            $table->string('log_code')->nullable(false)->change();
            $table->unique('log_code');
        });
    }

    public function down(): void
    {
        Schema::table('activity_log', function (Blueprint $table): void {
            $table->dropUnique(['log_code']);
            $table->dropColumn('log_code');
        });
    }
};
