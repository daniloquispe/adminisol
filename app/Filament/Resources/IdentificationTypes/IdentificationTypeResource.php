<?php

namespace App\Filament\Resources\IdentificationTypes;

use App\Filament\Resources\IdentificationTypes\Pages\CreateIdentificationType;
use App\Filament\Resources\IdentificationTypes\Pages\EditIdentificationType;
use App\Filament\Resources\IdentificationTypes\Pages\ListIdentificationTypes;
use App\Filament\Resources\IdentificationTypes\Schemas\IdentificationDocumentTypeForm;
use App\Filament\Resources\IdentificationTypes\Tables\IdentificationDocumentTypesTable;
use App\Models\IdentificationType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class IdentificationTypeResource extends Resource
{
    protected static ?string $model = IdentificationType::class;

	protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTableCells;

	protected static string|null|UnitEnum $navigationGroup = 'Maintenance';

    public static function form(Schema $schema): Schema
    {
        return IdentificationDocumentTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IdentificationDocumentTypesTable::configure($table);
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
            'index' => ListIdentificationTypes::route('/'),
            'create' => CreateIdentificationType::route('/create'),
            'edit' => EditIdentificationType::route('/{record}/edit'),
        ];
    }
}
