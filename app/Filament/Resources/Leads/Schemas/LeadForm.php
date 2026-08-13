<?php

namespace App\Filament\Resources\Leads\Schemas;

use Filament\Schemas\Components\Group;
use Filament\Schemas\Schema;

class LeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Group::make()
                ->schema(LeadProfileFormSections::make())
                ->columnSpan(['lg' => 2]),
            Group::make()
                ->schema(LeadCommercialFormSections::make())
                ->columnSpan(['lg' => 1]),
        ])->columns(3);
    }
}
