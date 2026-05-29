<?php

namespace App\Filament\Resources\PeruDepartments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PeruDepartmentsTable
{
	public static function configure(Table $table): Table
	{
		return $table
			// Order by name
			->modifyQueryUsing(fn(Builder $query) => $query->withCount('provinces'))
			->columns([
				TextColumn::make('id')
					->label('ID')
					->searchable(),
				TextColumn::make('name')
					->searchable()
					->weight(FontWeight::Bold),
				TextColumn::make('provinces_count')
					->label('Provinces')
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
