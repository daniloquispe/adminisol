<?php

namespace App\Filament\Resources\PeruDistricts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PeruDistrictsTable
{
	public static function configure(Table $table): Table
	{
		return $table
			->modifyQueryUsing(fn(Builder $query) => $query->with(['province', 'department']))
			->columns([
				TextColumn::make('id')
					->label('ID')
					->searchable(),
				TextColumn::make('department.name')
					->label('Department')
					->searchable(),
				TextColumn::make('province.name')
					->label('Province')
					->searchable(),
				TextColumn::make('name')
					->searchable()
					->weight(FontWeight::Bold),
			])
			->filters([
				SelectFilter::make('department')
					->relationship('department', 'name'),
				SelectFilter::make('province')
					->relationship('province', 'name'),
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
