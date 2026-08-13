<?php

namespace App\Models;

use App\Enums\DocumentStatus;
use App\Enums\PackageType;
use App\Enums\ProjectStatus;
use App\Enums\ServiceType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Project extends Model implements HasMedia
{
    use HasFactory, \Illuminate\Database\Eloquent\Concerns\HasUuids, \Illuminate\Database\Eloquent\SoftDeletes, InteractsWithMedia, \Spatie\Activitylog\Models\Concerns\LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'status', 'service_type', 'package_type',
                'lph_invoice_issuer', 'lph_invoice_number', 'lph_invoice_amount',
                'lph_invoice_due_date', 'lph_invoice_paid_at', 'lph_invoice_recorded_by',
            ])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('project')
            ->setDescriptionForEvent(fn (string $eventName) => "This project has been {$eventName}");
    }

    protected $guarded = [];

    protected $casts = [
        'service_type' => ServiceType::class,
        'package_type' => PackageType::class,
        'status' => ProjectStatus::class,
        'activated_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'installment_count' => 'integer',
        'lph_invoice_amount' => 'decimal:2',
        'lph_invoice_due_date' => 'date',
        'lph_invoice_paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Project $project): void {
            if (blank($project->project_number) && filled($project->client_id)) {
                $client = Client::query()->find($project->client_id);
                preg_match('/(\d{4})$/', (string) $client?->business_id, $matches);
                $clientSequence = $matches[1] ?? '0000';
                $projectSequence = static::query()->where('client_id', $project->client_id)->count() + 1;
                $project->project_number = sprintf('PRJ/PHC/%s/%s-%02d', now()->format('Y'), $clientSequence, $projectSequence);
            }

            if (blank($project->project_name) && filled($project->project_number)) {
                $service = $project->service_type instanceof ServiceType ? $project->service_type->value : $project->service_type;
                $project->project_name = $project->project_number.' — '.$service;
            }
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasManyThrough
    {
        return $this->hasManyThrough(
            Payment::class,
            Invoice::class,
            'project_id',
            'invoice_id',
            'id',
            'id',
        );
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ProjectAssignment::class);
    }

    public function sihalalCredential(): HasOne
    {
        return $this->hasOne(SihalalCredential::class);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function plottingMaterials(): HasMany
    {
        return $this->hasMany(PlottingMaterial::class);
    }

    public function plottingMenus(): HasMany
    {
        return $this->hasMany(PlottingMenu::class);
    }

    public function workflowSteps(): HasMany
    {
        return $this->hasMany(WorkflowStep::class);
    }

    public function workflowHistories(): HasMany
    {
        return $this->hasMany(WorkflowHistory::class);
    }

    public function auditSchedules(): HasMany
    {
        return $this->hasMany(AuditSchedule::class);
    }

    public function auditFindings(): HasMany
    {
        return $this->hasMany(AuditFinding::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class)->latest('created_at');
    }

    public function lphInvoiceRecorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lph_invoice_recorded_by');
    }

    public function getLphInvoiceStatusAttribute(): string
    {
        if (! $this->hasMedia('lph-invoice')) {
            return 'Belum Ada';
        }

        if (! $this->lph_invoice_paid_at || ! $this->hasMedia('lph-payment-proof')) {
            return 'Menunggu Pembayaran';
        }

        return 'Lunas';
    }

    public function getDocumentModuleStatus(): string
    {
        // Get all required document type IDs
        $requiredDocumentTypeIds = DocumentType::where('is_required', true)
            ->where('category', 'CLIENT_REQUIREMENT')
            ->where('is_active', true)
            ->pluck('id');

        if ($requiredDocumentTypeIds->isEmpty()) {
            return 'NOT_STARTED';
        }

        // Count how many distinct required document types have an UPLOADED document in this project
        $uploadedRequiredTypesCount = $this->documents()
            ->whereIn('document_type_id', $requiredDocumentTypeIds)
            ->where('status', DocumentStatus::UPLOADED)
            ->distinct('document_type_id')
            ->count('document_type_id');

        if ($uploadedRequiredTypesCount === 0) {
            return 'NOT_STARTED';
        }

        if ($uploadedRequiredTypesCount < $requiredDocumentTypeIds->count()) {
            return 'IN_PROGRESS';
        }

        return 'COMPLETE';
    }
}
