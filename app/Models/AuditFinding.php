<?php

namespace App\Models;

use App\Enums\AuditFindingCategory;
use App\Enums\AuditFindingSeverity;
use App\Enums\AuditFindingStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Support\LogOptions;

class AuditFinding extends Model
{
    use HasFactory, HasUuids, SoftDeletes, \Spatie\Activitylog\Models\Concerns\LogsActivity;

    protected $guarded = ['id'];

    protected $casts = [
        'due_date' => 'date',
        'resolved_at' => 'datetime',
        'category' => AuditFindingCategory::class,
        'severity' => AuditFindingSeverity::class,
        'status' => AuditFindingStatus::class,
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['finding_number', 'title', 'category', 'severity', 'status', 'corrective_action', 'due_date', 'resolved_by', 'resolved_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('audit-finding');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function auditSchedule(): BelongsTo
    {
        return $this->belongsTo(AuditSchedule::class);
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
