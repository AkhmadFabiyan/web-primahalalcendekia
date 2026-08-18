<?php

namespace App\Http\Controllers;

use App\Filament\Resources\AuditFindings\AuditFindingResource;
use App\Filament\Resources\AuditSchedulings\AuditSchedulingResource;
use App\Filament\Resources\DocumentSihalals\DocumentSihalalResource;
use App\Filament\Resources\Invoices\InvoiceResource;
use App\Filament\Resources\Leads\LeadResource;
use App\Filament\Resources\Plottings\PlottingResource;
use Illuminate\Http\JsonResponse;

class NavigationBadgeController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $resources = [
            LeadResource::class,
            InvoiceResource::class,
            DocumentSihalalResource::class,
            PlottingResource::class,
            AuditSchedulingResource::class,
            AuditFindingResource::class,
        ];

        $badges = collect($resources)
            ->filter(fn (string $resource): bool => $resource::canAccess())
            ->mapWithKeys(fn (string $resource): array => [
                parse_url($resource::getUrl('index'), PHP_URL_PATH) => (int) ($resource::getNavigationBadge() ?? 0),
            ]);

        return response()->json([
            'badges' => $badges,
        ])->header('Cache-Control', 'private, no-store');
    }
}
