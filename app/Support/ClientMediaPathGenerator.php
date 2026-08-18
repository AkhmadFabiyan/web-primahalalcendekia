<?php

namespace App\Support;

use App\Models\Certificate;
use App\Models\Document;
use App\Models\Invoice;
use App\Models\LandingPage;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

class ClientMediaPathGenerator implements PathGenerator
{
    /** @var array<string, string> */
    private const LEAD_DOCUMENT_TYPES = [
        'nib' => 'NIB',
        'owner_ktp' => 'KTP.M',
        'penyelia_ktp' => 'KTP.P',
        'slhs' => 'SLHS',
        'penyelia_photo' => 'PHOTO.PENYELIA',
    ];

    public function getPath(Media $media): string
    {
        return $this->basePath($media).'/';
    }

    public function getPathForConversions(Media $media): string
    {
        return $this->basePath($media).'/conversions/';
    }

    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->basePath($media).'/responsive-images/';
    }

    public static function projectRoot(Project $project): string
    {
        $clientKey = $project->client?->business_id ?: $project->client_id;
        $projectKey = $project->project_number ?: $project->id;

        return 'clients/'.self::safeSegment($clientKey).'/projects/'.self::safeSegment($projectKey);
    }

    private function basePath(Media $media): string
    {
        $legacyPath = (string) $media->getKey();
        $desiredPath = $this->desiredBasePath($media).'/'.$this->segment($media->uuid ?: $media->getKey());

        if ($this->usesLegacyPath($media, $legacyPath, $desiredPath)) {
            return $legacyPath;
        }

        return $desiredPath;
    }

    private function desiredBasePath(Media $media): string
    {
        $model = $media->model;

        return match (true) {
            $model instanceof Document => $this->documentPath($model),
            $model instanceof Lead => $this->leadPath($model, $media->collection_name),
            $model instanceof Payment => $this->paymentPath($model),
            $model instanceof Invoice => $this->invoicePath($model),
            $model instanceof LandingPage => 'landing/'.$this->segment($media->collection_name),
            $model instanceof Certificate => $this->projectPath($model->project).'/certificates/'.$this->segment($model->certificate_number ?: $model->id),
            $model instanceof Project => $this->projectMediaPath($model, $media->collection_name),
            default => 'media/'.$this->segment($media->model_type).'/'.$this->segment($media->model_id),
        };
    }

    private function documentPath(Document $document): string
    {
        $type = $this->segment($document->documentType?->code ?: $document->document_type_id);

        return $this->projectPath($document->project).'/documents/'.$type.'/versions/v'.max(1, (int) $document->version);
    }

    private function leadPath(Lead $lead, string $collection): string
    {
        $type = self::LEAD_DOCUMENT_TYPES[$collection] ?? $collection;

        return $this->leadBasePath($lead).'/documents/'.$this->segment($type);
    }

    private function paymentPath(Payment $payment): string
    {
        $invoice = $payment->invoice;

        return $this->invoiceBasePath($invoice)
            .'/payments/'.$this->segment($payment->payment_number ?: $payment->id);
    }

    private function invoicePath(Invoice $invoice): string
    {
        return $this->invoiceBasePath($invoice)
            .'/files/'.$this->segment($invoice->audience?->value ?? 'invoice');
    }

    private function invoiceBasePath(?Invoice $invoice): string
    {
        if (! $invoice) {
            return 'clients/unassigned/invoices';
        }

        $root = $invoice->project
            ? $this->projectPath($invoice->project)
            : $this->leadBasePath($invoice->lead);

        return $root.'/invoices/'.$this->segment($invoice->invoice_number ?: $invoice->id);
    }

    private function projectMediaPath(Project $project, string $collection): string
    {
        return match ($collection) {
            'lph-invoice' => $this->projectPath($project).'/invoices/lph-negara',
            'lph-payment-proof' => $this->projectPath($project).'/payments/lph-negara',
            default => $this->projectPath($project).'/files/'.$this->segment($collection),
        };
    }

    private function projectPath(?Project $project): string
    {
        if (! $project) {
            return 'clients/unassigned/projects/unassigned';
        }

        return self::projectRoot($project);
    }

    private function leadBasePath(?Lead $lead): string
    {
        if (! $lead) {
            return 'clients/unassigned/projects/incoming';
        }

        $clientKey = $lead->client?->business_id ?: $lead->reserved_client_id ?: 'pending-'.$lead->lead_number;

        return 'clients/'.$this->segment($clientKey).'/projects/incoming-'.$this->segment($lead->lead_number ?: $lead->id);
    }

    private function usesLegacyPath(Media $media, string $legacyPath, string $desiredPath): bool
    {
        if (! $media->exists || blank($media->file_name)) {
            return false;
        }

        $disk = Storage::disk($media->disk);

        return $disk->exists($legacyPath.'/'.$media->file_name)
            && ! $disk->exists($desiredPath.'/'.$media->file_name);
    }

    private function segment(mixed $value): string
    {
        return self::safeSegment($value);
    }

    private static function safeSegment(mixed $value): string
    {
        $segment = preg_replace('/[^A-Za-z0-9._-]+/', '-', trim((string) $value));

        return trim((string) $segment, '-.') ?: 'unassigned';
    }
}
