<?php

namespace App\Filament\Resources\InvoiceTypes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InvoiceTypesTable
{
	public static function configure(Table $table): Table
	{
		return $table
			->columns([
				// Code
				TextColumn::make('code')
					->searchable(),
				// Name
				TextColumn::make('name')
					->weight(FontWeight::Bold)
					->searchable(),
				// Tax?
				IconColumn::make('has_tax')
					->boolean()
					->label('Tax?'),
				// Enabled?
				IconColumn::make('is_active')
					->boolean()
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
