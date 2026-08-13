<?php

namespace App\Filament\Clusters\Settings\Resources\DocumentTypes\Pages;

use App\Filament\Clusters\Settings\Resources\DocumentTypes\DocumentTypeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDocumentType extends CreateRecord
{
    protected static string $resource = DocumentTypeResource::class;
}
