<?php

namespace App\Filament\Resources\PeruProvinces;

use App\Filament\Resources\PeruProvinces\Pages\CreatePeruProvince;
use App\Filament\Resources\PeruProvinces\Pages\EditPeruProvince;
use App\Filament\Resources\PeruProvinces\Pages\ListPeruProvinces;
use App\Filament\Resources\PeruProvinces\Schema\PeruProvinceForm;
use App\Filament\Resources\PeruProvinces\Tables\PeruProvincesTable;
use App\Models\PeruProvince;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PeruProvinceResource extends Resource
{
    protected static ?string $model = PeruProvince::class;

	protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

	protected static string|null|UnitEnum $navigationGroup = 'Ubigeo';

	protected static ?string $modelLabel = 'Peru province';

	protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return PeruProvinceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PeruProvincesTable::configure($table);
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
            'index' => ListPeruProvinces::route('/'),
            'create' => CreatePeruProvince::route('/create'),
            'edit' => EditPeruProvince::route('/{record}/edit'),
        ];
    }
}
