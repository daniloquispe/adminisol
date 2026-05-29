<?php

namespace App\Filament\Resources\BankAccounts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class BankAccountsTable
{
	public static function configure(Table $table): Table
	{
		return $table
			->columns([
				// Bank name
				TextColumn::make('bank.name'),
				// Number
				TextColumn::make('number'),
				// Currency
				TextColumn::make('currency.code'),
				// Enabled?
				ToggleColumn::make('is_active')
					->label('Active?'),
			])
			->filters([
				//
			])
			->recordActions([
				EditAction::make(),
			])
			->toolbarActions([
				BulkActionGroup::make([
					DeleteBulkAction::make(),
				]),
			]);
	}
}
