<?php

namespace App\Filament\Resources\HostingPlans;

use App\Filament\Resources\HostingPlans\Pages\CreateHostingPlan;
use App\Filament\Resources\HostingPlans\Pages\EditHostingPlan;
use App\Filament\Resources\HostingPlans\Pages\ListHostingPlans;
use App\Filament\Resources\HostingPlans\Schemas\HostingPlanForm;
use App\Filament\Resources\HostingPlans\Tables\HostingPlansTable;
use App\Models\HostingPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class HostingPlanResource extends Resource
{
    protected static ?string $model = HostingPlan::class;

	protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTableCells;

	protected static string|null|UnitEnum $navigationGroup = 'Maintenance';

    public static function form(Schema $schema): Schema
    {
        return HostingPlanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HostingPlansTable::configure($table);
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
            'index' => ListHostingPlans::route('/'),
            'create' => CreateHostingPlan::route('/create'),
            'edit' => EditHostingPlan::route('/{record}/edit'),
        ];
    }
}
