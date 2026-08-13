<?php

namespace App\Models;

use App\Enums\AuditMethod;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Support\LogOptions;

class AuditSchedule extends Model
{
    use HasFactory, HasUuids, SoftDeletes, \Spatie\Activitylog\Models\Concerns\LogsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'is_current' => 'boolean',
        'audit_method' => AuditMethod::class,
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['scheduled_at', 'location', 'audit_method', 'notes', 'is_current'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('audit-schedule');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(AuditScheduleHistory::class);
    }
}
