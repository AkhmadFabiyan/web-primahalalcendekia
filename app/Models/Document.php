<?php

namespace App\Models;

use App\Enums\DocumentStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Document extends Model implements HasMedia
{
    use HasUuids;
    use InteractsWithMedia;
    use LogsActivity;
    use SoftDeletes;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'version', 'is_client_visible'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('document')
            ->setDescriptionForEvent(fn (string $eventName) => "This document has been {$eventName}");
    }

    protected $guarded = [];

    protected $casts = [
        'is_client_visible' => 'boolean',
        'uploaded_at' => 'datetime',
        'status' => DocumentStatus::class,
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
