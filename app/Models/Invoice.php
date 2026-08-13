<?php

namespace App\Models;

use App\Enums\FinancialDirection;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Invoice extends Model implements HasMedia
{
    use HasFactory, \Illuminate\Database\Eloquent\Concerns\HasUuids, \Illuminate\Database\Eloquent\SoftDeletes, InteractsWithMedia, \Spatie\Activitylog\Models\Concerns\LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'total', 'due_date', 'published_at', 'paid_at', 'cancelled_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('invoice')
            ->setDescriptionForEvent(fn (string $eventName) => "This invoice has been {$eventName}");
    }

    protected $guarded = [];

    protected $casts = [
        'invoice_type' => InvoiceType::class,
        'audience' => InvoiceAudience::class,
        'status' => InvoiceStatus::class,
        'financial_direction' => FinancialDirection::class,
        'billing_snapshot' => 'array',
        'due_date' => 'date',
        'issued_at' => 'datetime',
        'published_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function verifiedTotal(): float
    {
        return (float) $this->payments()
            ->where('status', PaymentStatus::VERIFIED)
            ->sum('amount');
    }

    public function remainingAmount(): float
    {
        return max(round((float) $this->total - $this->verifiedTotal(), 2), 0);
    }
}
