<?php

namespace App\Filament\Resources\PaymentVerifications\Pages;

use App\Filament\Resources\PaymentVerifications\PaymentVerificationResource;
use Filament\Resources\Pages\ListRecords;

class ListPaymentVerifications extends ListRecords
{
    protected static string $resource = PaymentVerificationResource::class;
}
