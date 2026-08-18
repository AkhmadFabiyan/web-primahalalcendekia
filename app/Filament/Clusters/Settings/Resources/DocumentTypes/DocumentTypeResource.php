<?php

namespace App\Filament\Clusters\Settings\Resources\DocumentTypes;

use App\Filament\Clusters\Settings;
use App\Filament\Clusters\Settings\Resources\DocumentTypes\Pages\CreateDocumentType;
use App\Filament\Clusters\Settings\Resources\DocumentTypes\Pages\EditDocumentType;
use App\Filament\Clusters\Settings\Resources\DocumentTypes\Pages\ListDocumentTypes;
use App\Filament\Clusters\Settings\Resources\DocumentTypes\Schemas\DocumentTypeForm;
use App\Filament\Clusters\Settings\Resources\DocumentTypes\Tables\DocumentTypesTable;
use App\Models\DocumentType;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class DocumentTypeResource extends Resource
{
    protected static ?string $model = DocumentType::class;

    protected static ?string $modelLabel = 'Jenis Dokumen';

    protected static ?string $pluralModelLabel = 'Jenis Dokumen';

    protected static ?string $navigationLabel = 'Jenis Dokumen';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $cluster = Settings::class;

    public static function canAccess(): bool
    {
        return auth()->user()->can('Override:Workflow');
    }

    public static function form(Schema $schema): Schema
    {
        return DocumentTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DocumentTypesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDocumentTypes::route('/'),
            'create' => CreateDocumentType::route('/create'),
            'edit' => EditDocumentType::route('/{record}/edit'),
        ];
    }
}
