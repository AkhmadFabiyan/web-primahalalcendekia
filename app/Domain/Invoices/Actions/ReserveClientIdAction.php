<?php

namespace App\Domain\Invoices\Actions;

use App\Models\Client;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;

class ReserveClientIdAction
{
    public function execute(Lead $lead): string
    {
        if (! empty($lead->reserved_client_id)) {
            return $lead->reserved_client_id;
        }

        // Must be in transaction because of lockForUpdate
        return DB::transaction(function () use ($lead) {
            $lockedLead = Lead::query()->lockForUpdate()->findOrFail($lead->id);

            if (! empty($lockedLead->reserved_client_id)) {
                return $lockedLead->reserved_client_id;
            }

            $year = date('Y');
            $prefix = "PHC-HAL-{$year}-";

            // Find last business_id in clients
            $lastClient = Client::where('business_id', 'like', "{$prefix}%")
                ->lockForUpdate()
                ->orderBy('business_id', 'desc')
                ->first();

            $sequence = 1;
            if ($lastClient) {
                $lastSequence = (int) substr($lastClient->business_id, -4);
                $sequence = $lastSequence + 1;
            }

            // Also check reserved IDs in leads to ensure no collision
            $lastReservedLead = Lead::where('reserved_client_id', 'like', "{$prefix}%")
                ->lockForUpdate()
                ->orderBy('reserved_client_id', 'desc')
                ->first();

            if ($lastReservedLead) {
                $lastReservedSeq = (int) substr($lastReservedLead->reserved_client_id, -4);
                if ($lastReservedSeq >= $sequence) {
                    $sequence = $lastReservedSeq + 1;
                }
            }

            $reservedId = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);

            $lockedLead->forceFill(['reserved_client_id' => $reservedId])->saveQuietly();

            return $reservedId;
        });
    }
}
