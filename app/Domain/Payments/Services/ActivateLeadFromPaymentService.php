<?php

namespace App\Domain\Payments\Services;

use App\Domain\Documents\Actions\SyncPublicLeadDocumentsAction;
use App\Domain\Invoices\Support\FinanceAuthorization;
use App\Enums\ClientType;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\LeadStatus;
use App\Enums\ProjectStatus;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ActivateLeadFromPaymentService
{
    public function __construct(
        private readonly SyncPublicLeadDocumentsAction $syncPublicLeadDocuments,
    ) {}

    /** @return array{0: ?Lead, 1: ?Project} */
    public function execute(Invoice $invoice, ?Invoice $partnerInvoice, User $actor): array
    {
        $project = $invoice->project_id ? Project::query()->find($invoice->project_id) : null;

        if (! $this->isFirstPaidActivationInvoice($invoice) || $invoice->project_id || ! $invoice->lead_id) {
            return [null, $project];
        }

        $lead = Lead::query()->lockForUpdate()->find($invoice->lead_id);

        if (! $lead || $lead->status !== LeadStatus::DRAFT) {
            return [null, $project];
        }

        $client = $this->resolveClient($lead);
        $project = $this->createProject($lead, $client);

        $this->createInitialAssignments($project, $lead, $actor);
        Invoice::query()->where('lead_id', $lead->id)->update(['project_id' => $project->id]);
        $partnerInvoice?->update(['partner_id' => $client->partner_id]);

        $lead->update(['status' => LeadStatus::DEAL]);

        DB::afterCommit(function () use ($lead, $project, $actor): void {
            try {
                $this->syncPublicLeadDocuments->execute($lead->fresh(), $project->fresh(), $actor);
            } catch (\Throwable $exception) {
                report($exception);
            }
        });

        return [$lead, $project];
    }

    private function isFirstPaidActivationInvoice(Invoice $invoice): bool
    {
        return $invoice->sequence === 1
            && $invoice->invoice_type === InvoiceType::ACTIVATION
            && $invoice->audience === InvoiceAudience::CLIENT
            && $invoice->status === InvoiceStatus::PAID;
    }

    private function resolveClient(Lead $lead): Client
    {
        if ($lead->client_id) {
            return Client::query()->lockForUpdate()->findOrFail($lead->client_id);
        }

        $client = Client::query()->create([
            'business_id' => $lead->reserved_client_id,
            'client_type' => $lead->client_type,
            'partner_id' => $this->resolvePartner($lead),
            'company_name' => $lead->company_name,
            'company_type' => $lead->company_type,
            'business_sector' => $lead->business_sector,
            'address' => $lead->address,
            'city' => $lead->city,
            'province' => $lead->province,
            'postal_code' => $lead->postal_code,
            'pic_name' => $lead->pic_name,
            'pic_phone' => $lead->pic_phone,
            'pic_email' => $lead->pic_email,
            'foundation_name' => $lead->foundation_name,
            'slhs_status' => $lead->slhs_status,
            'owner_name' => $lead->owner_name,
            'owner_phone' => $lead->owner_phone,
            'penyelia_name' => $lead->penyelia_name,
            'penyelia_phone' => $lead->penyelia_phone,
            'penyelia_email' => $lead->penyelia_email,
            'penyelia_education' => $lead->penyelia_education,
        ]);

        $lead->update(['client_id' => $client->id]);

        return $client;
    }

    private function createProject(Lead $lead, Client $client): Project
    {
        $projectSequence = Project::query()->where('client_id', $client->id)->lockForUpdate()->count() + 1;
        preg_match('/(\d{4})$/', $client->business_id, $matches);
        $clientSequence = $matches[1] ?? '0000';
        $projectNumber = sprintf('PRJ/PHC/%s/%s-%02d', now()->format('Y'), $clientSequence, $projectSequence);

        return Project::query()->create([
            'client_id' => $client->id,
            'project_number' => $projectNumber,
            'project_name' => "{$projectNumber} — {$lead->service_type->value}",
            'service_type' => $lead->service_type,
            'package_type' => $lead->package_type,
            'client_nominal' => $lead->client_nominal,
            'partner_nominal' => $lead->partner_nominal,
            'payment_scheme' => $lead->payment_scheme,
            'installment_count' => $lead->installment_count,
            'status' => ProjectStatus::ACTIVE,
            'activated_at' => now(),
        ]);
    }

    private function createInitialAssignments(Project $project, Lead $lead, User $actor): void
    {
        ProjectAssignment::query()->create([
            'project_id' => $project->id,
            'user_id' => $lead->marketing_id,
            'assignment_role' => 'Marketing',
            'assigned_by' => $lead->marketing_id,
            'assigned_at' => now(),
        ]);

        if ($actor->can('Verify:Payments')) {
            ProjectAssignment::query()->create([
                'project_id' => $project->id,
                'user_id' => $actor->id,
                'assignment_role' => FinanceAuthorization::assignmentRole(),
                'assigned_by' => $actor->id,
                'assigned_at' => now(),
            ]);
        }
    }

    private function resolvePartner(Lead $lead): ?string
    {
        return $lead->client_type === ClientType::PARTNER
            ? $lead->partner_id
            : null;
    }
}
