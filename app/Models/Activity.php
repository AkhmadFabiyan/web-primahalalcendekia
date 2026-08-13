<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity as SpatieActivity;

class Activity extends SpatieActivity
{
    use HasUuids;

    private bool $holdsLogCodeLock = false;

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Activity $activity): void {
            $activity->prepareForPersistence();
        });

        static::created(fn (Activity $activity) => $activity->releaseLogCodeLock());
    }

    public function resolveProjectId(): ?string
    {
        $subject = $this->subject;

        if (! $subject instanceof Model) {
            return null;
        }

        if ($subject instanceof Project) {
            return $subject->getKey();
        }

        $projectId = $subject->getAttribute('project_id');

        if (filled($projectId)) {
            return (string) $projectId;
        }

        if ($subject instanceof Payment) {
            return $subject->invoice?->project_id;
        }

        return null;
    }

    public function prepareForPersistence(): void
    {
        if (blank($this->log_code)) {
            $this->acquireLogCodeLock();
            $this->log_code = $this->nextLogCode();
        }

        $this->project_id ??= $this->resolveProjectId();

        $properties = $this->properties ?? collect();
        $context = (array) $properties->get('context', []);
        $context['division'] ??= $this->resolveDivision();
        $context['note'] ??= $this->description;
        $this->properties = $properties->put('context', $context);
    }

    public function releasePersistenceLock(): void
    {
        $this->releaseLogCodeLock();
    }

    /**
     * Get the project associated with the activity log.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    private function nextLogCode(): string
    {
        $latest = static::query()
            ->whereNotNull('log_code')
            ->orderByRaw('LENGTH(log_code) DESC')
            ->orderByDesc('log_code')
            ->value('log_code');

        return sprintf('LOG-%04d', ((int) str_replace('LOG-', '', (string) $latest)) + 1);
    }

    private function resolveDivision(): string
    {
        $causer = $this->causer;

        if ($causer instanceof User && method_exists($causer, 'getRoleNames')) {
            return $causer->getRoleNames()->first() ?? 'Sistem';
        }

        return 'Sistem';
    }

    private function acquireLogCodeLock(): void
    {
        if ($this->holdsLogCodeLock || DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        $result = DB::selectOne("SELECT GET_LOCK('phc_activity_log_code', 10) AS acquired");

        if ((int) ($result->acquired ?? 0) !== 1) {
            throw new \RuntimeException('Gagal memperoleh lock untuk nomor Activity Log.');
        }

        $this->holdsLogCodeLock = true;
    }

    private function releaseLogCodeLock(): void
    {
        if (! $this->holdsLogCodeLock || DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::selectOne("SELECT RELEASE_LOCK('phc_activity_log_code') AS released");
        $this->holdsLogCodeLock = false;
    }
}
