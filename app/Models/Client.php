<?php

namespace App\Models;

use App\Enums\ClientType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Client extends Model implements HasMedia
{
    use HasFactory, HasUuids, \Illuminate\Database\Eloquent\SoftDeletes, InteractsWithMedia, \Spatie\Activitylog\Models\Concerns\LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'business_id', 'client_type', 'partner_id', 'company_name',
                'company_type', 'business_sector', 'address', 'city', 'province',
                'postal_code', 'pic_name', 'pic_phone', 'pic_email',
            ])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('client')
            ->setDescriptionForEvent(fn (string $eventName) => "This client has been {$eventName}");
    }

    protected $guarded = [];

    protected $casts = [
        'client_type' => ClientType::class,
    ];

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    protected static function booted()
    {
        static::saving(function ($client) {
            if ($client->client_type === ClientType::DIRECT) {
                $client->partner_id = null;
            }
        });
    }
}
