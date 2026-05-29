<?php

namespace App\Filament\Resources\Domains\Tables;

use App\Enums\DomainStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DomainsTable
{
	/**
	 * @todo Refactor this method (for domains)
	 */
	private static function statuses(): array
	{
		return collect(DomainStatus::cases())->pluck('name', 'value')->toArray();
	}

	public static function configure(Table $table): Table
	{
		return $table
			// Order by name
			->modifyQueryUsing(fn(Builder $query) => $query->orderBy('name'))
			->columns([
				// Domain name
				TextColumn::make('name')
					->label('Domain')
					->weight(FontWeight::Bold)
					->searchable(),
				// Customer
				TextColumn::make('customer.name')
					->searchable(),
				// Status
				TextColumn::make('status')
					->badge()
					->color(fn($state): string => match ($state)
					{
						DomainStatus::Active => 'success',
						DomainStatus::Expired => 'warning',
						DomainStatus::Cancelled => 'danger',
						default => 'gray'
					})
					->formatStateUsing(fn($state) => $state->name),
			])
			->filters([
				// Filter by customer
				SelectFilter::make('client_id')
					->label('Customer')
					->relationship('customer', 'name'),
				// Filter by status
				SelectFilter::make('status')
					->options(self::statuses())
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
