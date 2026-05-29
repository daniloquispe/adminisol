<?php

namespace App\Filament\Resources\PeruDepartments;

use App\Filament\Resources\PeruDepartments\Pages\CreatePeruDepartment;
use App\Filament\Resources\PeruDepartments\Pages\EditPeruDepartment;
use App\Filament\Resources\PeruDepartments\Pages\ListPeruDepartments;
use App\Filament\Resources\PeruDepartments\Schemas\PeruDepartmentForm;
use App\Filament\Resources\PeruDepartments\Tables\PeruDepartmentsTable;
use App\Models\PeruDepartment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PeruDepartmentResource extends Resource
{
    protected static ?string $model = PeruDepartment::class;

	protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

	protected static string|null|UnitEnum $navigationGroup = 'Ubigeo';

	protected static ?string $modelLabel = 'Peru department';

	protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return PeruDepartmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PeruDepartmentsTable::configure($table);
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
            'index' => ListPeruDepartments::route('/'),
            'create' => CreatePeruDepartment::route('/create'),
            'edit' => EditPeruDepartment::route('/{record}/edit'),
        ];
    }
}
