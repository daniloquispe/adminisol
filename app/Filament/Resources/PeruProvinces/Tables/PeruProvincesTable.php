<?php

namespace App\Filament\Resources\PeruProvinces\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PeruProvincesTable
{
	public static function configure(Table $table): Table
	{
		return $table
			->modifyQueryUsing(fn(Builder $query) => $query->with('department')->withCount('districts'))
			->columns([
				TextColumn::make('id')
					->label('ID')
					->searchable(),
				TextColumn::make('department.name')
					->label('Department')
					->searchable(),
				TextColumn::make('name')
					->searchable()
					->weight(FontWeight::Bold),
				TextColumn::make('districts_count')
					->label('Districts')
			])
			->filters([
				SelectFilter::make('department')
					->relationship('department', 'name')
					->searchable()
					->preload(),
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
