<?php

namespace App\Filament\Resources\Currencies\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CurrenciesTable
{
	public static function configure(Table $table): Table
	{
		return $table
			// Order by code
			->modifyQueryUsing(fn(Builder $query) => $query->orderBy('code'))
			->columns([
				// Code
				TextColumn::make('code')->searchable()->sortable(),
				// Name
				TextColumn::make('name')->searchable()->sortable(),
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
