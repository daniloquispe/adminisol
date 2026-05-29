<?php

namespace App\Filament\Resources\HostingPlans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HostingPlansTable
{
	public static function configure(Table $table): Table
	{
		return $table
			->columns([
				// Name
				TextColumn::make('name')
					->weight(FontWeight::Bold)
					->sortable(),
				// Plan type
				TextColumn::make('type.name')
					->sortable(),
				// Per-year price (PEN)
				TextColumn::make('price_year')
					->label('Price (year)')
					->money('PEN')
					->sortable(),
				// Per-month price (PEN)
				TextColumn::make('price_month')
					->label('Price (month)')
					->money('PEN')
					->sortable(),
				// Accounts
				TextColumn::make('accounts_count')
					->label('Accounts')
					->counts('accounts')
					->sortable(),
			])
			->filters([
				// Filter by plan type
				SelectFilter::make('type_id')
					->relationship('type', 'name')
					->label('Plan type'),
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
