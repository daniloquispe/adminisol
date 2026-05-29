<?php

namespace App\Filament\Resources\HostingPlanTypes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HostingPlanTypesTable
{
	public static function configure(Table $table): Table
	{
		return $table
			->columns([
				// Order number
				TextColumn::make('order')
					->sortable(),
				// Name
				TextColumn::make('name')
					->weight(FontWeight::Bold)
					->sortable(),
				// Base color
				ColorColumn::make('color')
					->label('Base color'),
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
