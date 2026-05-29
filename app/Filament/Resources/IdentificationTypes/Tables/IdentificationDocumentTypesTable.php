<?php

namespace App\Filament\Resources\IdentificationTypes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class IdentificationDocumentTypesTable
{
	public static function configure(Table $table): Table
	{
		return $table
			->columns([
				// Code
				TextColumn::make('code'),
				// Name
				TextColumn::make('name')->weight(FontWeight::Bold),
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
