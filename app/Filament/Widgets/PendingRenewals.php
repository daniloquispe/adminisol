<?php

namespace App\Filament\Widgets;

use App\Models\Renewal;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PendingRenewals extends BaseWidget
{
	protected int | string | array $columnSpan = 'full';

	public function table(Table $table): Table
    {
		return $table
            ->query(
				fn() => Renewal::query()
					->withExists(['hostingAccounts', 'domains'])
					->whereNull('renewed_at')
					->oldest()
            )
            ->columns([
				TextColumn::make('customer.name')->label('Customer'),
				TextColumn::make('due_at')
					->label('Due date')
					->description(fn(Renewal $renewal): string => $renewal->due_at->diffForHumans())
					->date(),
				Tables\Columns\IconColumn::make('hosting_accounts_exists')
					->label('Hosting accounts?')
					->boolean()
					->alignCenter(),
				Tables\Columns\IconColumn::make('domains_exists')
					->label('Domains?')
					->boolean()
					->alignCenter(),
				TextColumn::make('amount')
					->label('Amount')
					->money('PEN'),
            ]);
    }
}
