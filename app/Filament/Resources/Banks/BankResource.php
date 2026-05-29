<?php

namespace App\Filament\Resources\Banks;

use App\Filament\Resources\Banks\Pages\CreateBank;
use App\Filament\Resources\Banks\Pages\EditBank;
use App\Filament\Resources\Banks\Pages\ListBanks;
use App\Filament\Resources\Banks\Schemas\BankForm;
use App\Filament\Resources\Banks\Tables\BanksTable;
use App\Models\Bank;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BankResource extends Resource
{
    protected static ?string $model = Bank::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTableCells;

	protected static string|null|UnitEnum $navigationGroup = 'Maintenance';

    /*public static function form(Form $form): Form
    {
        return $form
            ->schema([
				// Name
				Forms\Components\TextInput::make('name')
					->required()
					->unique(ignoreRecord: true),
				// SWIFT code
				Forms\Components\TextInput::make('swift')
					->label('SWIFT code')
					->unique(ignoreRecord: true),
				// Enabled?
				Forms\Components\Checkbox::make('is_enabled')
					->default(true)
					->label('Is active?')
            ]);
    }*/

	public static function form(Schema $schema): Schema
	{
		return BankForm::configure($schema);
	}

    /*public static function table(Table $table): Table
    {
        return $table
			// Order by name
			->modifyQueryUsing(fn(Builder $query) => $query->orderBy('name'))
            ->columns([
				// Name
				Tables\Columns\TextColumn::make('name')
					->sortable(),
				// SWIFT code
				Tables\Columns\TextColumn::make('swift')
					->sortable(),
				// Enabled?
				Tables\Columns\IconColumn::make('is_enabled')
					->boolean()
					->label('Active?'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }*/

	public static function table(Table $table): Table
	{
		return BanksTable::configure($table);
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
            'index' => ListBanks::route('/'),
            'create' => CreateBank::route('/create'),
            'edit' => EditBank::route('/{record}/edit'),
        ];
    }
}
