<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Support\LogOptions;

class WorkflowStep extends Model
{
    use HasUuids, \Spatie\Activitylog\Models\Concerns\LogsActivity;

    protected $guarded = [];

    protected $casts = [
        'is_required' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'started_at', 'completed_at', 'last_changed_by'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('workflow');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
