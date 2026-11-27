<?php

namespace App\Modules\Projects\Models;

use App\Models\User;
use App\Modules\Projects\Enums\CertificateDeliveryStatus;
use App\Modules\Projects\Enums\ProjectStatus;
use App\Modules\Projects\Traits\LocksWhenProjectLocked;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Certificate extends Model implements HasMedia
{
    use HasUuids, InteractsWithMedia;
    use LocksWhenProjectLocked {
        checkProjectLock as protected baseCheckProjectLock;
    }

    public const DELIVERY_FIELDS = ['delivery_status', 'courier', 'tracking_number', 'delivery_updated_at'];

    protected $fillable = [
        'project_id',
        'certificate_number',
        'issued_at',
        'valid_until',
        'uploaded_by',
        'delivery_status',
        'courier',
        'tracking_number',
        'delivery_updated_at',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'valid_until' => 'date',
        'delivery_status' => CertificateDeliveryStatus::class,
        'delivery_updated_at' => 'datetime',
    ];

    protected $attributes = [
        'delivery_status' => 'NOT_PROCESSED',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('certificate')
            ->singleFile()
            ->acceptsMimeTypes(['application/pdf'])
            ->useDisk('private');
    }

    // Pengiriman fisik sering terjadi setelah lunas: field pengiriman tetap boleh diubah saat Project Selesai (bukan Dibatalkan).
    protected function checkProjectLock(): void
    {
        $onlyDelivery = !array_diff(array_keys($this->getDirty()), [...self::DELIVERY_FIELDS, 'updated_at']);

        if ($onlyDelivery && $this->project?->status === ProjectStatus::COMPLETED) {
            return;
        }

        $this->baseCheckProjectLock();
    }
}
