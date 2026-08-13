<?php

namespace App\Models;

use App\Enums\ClientType;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceType;
use App\Enums\LeadStatus;
use App\Enums\PackageType;
use App\Enums\PaymentScheme;
use App\Enums\ServiceType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Lead extends Model implements HasMedia
{
    use HasFactory, \Illuminate\Database\Eloquent\Concerns\HasUuids, InteractsWithMedia;

    protected $guarded = [];

    protected $casts = [
        'client_type' => ClientType::class,
        'service_type' => ServiceType::class,
        'package_type' => PackageType::class,
        'status' => LeadStatus::class,
        'payment_scheme' => PaymentScheme::class,
    ];

    protected static function booted()
    {
        static::creating(function ($lead) {
            if (empty($lead->status)) {
                $lead->status = LeadStatus::DRAFT->value;
            }
            if (empty($lead->form_token)) {
                $lead->form_token = Str::random(32);
            }
            if (empty($lead->form_status)) {
                $lead->form_status = 'DRAFT';
            }
            if (empty($lead->lead_number)) {
                $year = date('Y');
                $lastLead = self::where('lead_number', 'like', "PHC-LEAD-{$year}-%")
                    ->orderBy('lead_number', 'desc')
                    ->first();

                if ($lastLead) {
                    $lastSequence = (int) substr($lastLead->lead_number, -4);
                    $nextSequence = str_pad($lastSequence + 1, 4, '0', STR_PAD_LEFT);
                } else {
                    $nextSequence = '0001';
                }

                $lead->lead_number = "PHC-LEAD-{$year}-{$nextSequence}";
            }
        });

        static::saving(function ($lead) {
            if ($lead->payment_scheme === PaymentScheme::SINGLE_PAYMENT) {
                $lead->installment_count = 1;
            }

            if ($lead->client_type === ClientType::DIRECT) {
                $lead->partner_id = null;
                $lead->partner_name = null;
                $lead->partner_pic_name = null;
                $lead->partner_phone = null;
                $lead->partner_email = null;
                $lead->partner_nominal = null;
            }
        });
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function marketing(): BelongsTo
    {
        return $this->belongsTo(User::class, 'marketing_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function project(): HasOneThrough
    {
        return $this->hasOneThrough(Project::class, Invoice::class, 'lead_id', 'id', 'id', 'project_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function activationInvoice(): HasOne
    {
        return $this->hasOne(Invoice::class)
            ->where('invoice_type', InvoiceType::ACTIVATION)
            ->where('audience', InvoiceAudience::CLIENT)
            ->where('sequence', 1);
    }

    public function getDisplayClientIdAttribute(): ?string
    {
        if ($this->status !== LeadStatus::DEAL) {
            return null;
        }

        return $this->client?->business_id;
    }
}
