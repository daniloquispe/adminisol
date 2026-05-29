<?php

namespace App\Filament\Resources\PeruDistricts;

use App\Filament\Resources\PeruDistricts\Pages\CreatePeruDistrict;
use App\Filament\Resources\PeruDistricts\Pages\EditPeruDistrict;
use App\Filament\Resources\PeruDistricts\Pages\ListPeruDistricts;
use App\Filament\Resources\PeruDistricts\Schemas\PeruDistrictForm;
use App\Filament\Resources\PeruDistricts\Tables\PeruDistrictsTable;
use App\Models\PeruDistrict;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PeruDistrictResource extends Resource
{
    protected static ?string $model = PeruDistrict::class;

	protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

	protected static string|null|UnitEnum $navigationGroup = 'Ubigeo';

	protected static ?string $modelLabel = 'Peru district';

	protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return PeruDistrictForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PeruDistrictsTable::configure($table);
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
            'index' => ListPeruDistricts::route('/'),
            'create' => CreatePeruDistrict::route('/create'),
            'edit' => EditPeruDistrict::route('/{record}/edit'),
        ];
    }
}
