<?php

namespace App\Filament\Resources\HostingPlanTypes;

use App\Filament\Resources\HostingPlanTypes\Pages\CreateHostingPlanType;
use App\Filament\Resources\HostingPlanTypes\Pages\EditHostingPlanType;
use App\Filament\Resources\HostingPlanTypes\Pages\ListHostingPlanTypes;
use App\Filament\Resources\HostingPlanTypes\Schemas\HostingPlanTypeForm;
use App\Filament\Resources\HostingPlanTypes\Tables\HostingPlanTypesTable;
use App\Models\HostingPlanType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class HostingPlanTypeResource extends Resource
{
    protected static ?string $model = HostingPlanType::class;

	protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTableCells;

	protected static string|null|UnitEnum $navigationGroup = 'Maintenance';

    public static function form(Schema $schema): Schema
    {
        return HostingPlanTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HostingPlanTypesTable::configure($table);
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
            'index' => ListHostingPlanTypes::route('/'),
            'create' => CreateHostingPlanType::route('/create'),
            'edit' => EditHostingPlanType::route('/{record}/edit'),
        ];
    }
}
