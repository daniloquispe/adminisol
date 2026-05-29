<?php

namespace App\Filament\Resources\HostingAccounts\Tables;

use App\Enums\HostingAccountStatus;
use App\Models\HostingAccount;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HostingAccountsTable
{
	/**
	 * @todo Refactor this method (for hosting accounts)
	 */
	private static function statuses(): array
	{
		return collect(HostingAccountStatus::cases())->pluck('name', 'value')->toArray();
	}

	public static function configure(Table $table): Table
	{
		return $table
			->columns([
				// Main domain
				TextColumn::make('mainDomain.name')
					->weight(FontWeight::Bold)
					->searchable()
					->sortable(),
				// Client
				TextColumn::make('customer.name')
					->searchable()
					->sortable(),
				// Hosting plan
				TextColumn::make('plan.name')
					->searchable()
					->sortable(),
				// Status
				TextColumn::make('status')
					->badge()
					->color(fn($state): string => match ($state)
					{
						HostingAccountStatus::Active => 'success',
						HostingAccountStatus::Suspended => 'warning',
						HostingAccountStatus::Terminated => 'danger',
						default => 'gray'
					})
					->formatStateUsing(fn($state) => $state->name)
					->sortable(),
			])
			->filters([
				// Filter by customer
				SelectFilter::make('client_id')
					->label('Customer')
					->relationship('customer', 'name')
					->searchable()
					->preload(),
				// Filter by hosting plan
				SelectFilter::make('plan_id')
					->label('Plan')
					->relationship('plan', 'name'),
				// Filter by status
				SelectFilter::make('status')
					->options(self::statuses())
			])
			->recordActions([
				// Links
				ActionGroup::make([
					// Go to cPanel
					Action::make('link_cpanel')
						->icon('heroicon-m-link')
						->label('cPanel')
						->url(fn(HostingAccount $account) => $account->cpanelUrl, true)
						->disabled(fn(HostingAccount $account) => $account->status !== HostingAccountStatus::Active),
					// Go to Webmail
					Action::make('link_webmail')
						->icon('heroicon-m-link')
						->label('Webmail')
						->url(fn(HostingAccount $account) => $account->webmailUrl, true)
						->disabled(fn(HostingAccount $account) => $account->status !== HostingAccountStatus::Active),
				])
					->link()
					->label('Links')
					->icon('heroicon-m-link'),
				// Edit
				EditAction::make(),
			])
			->toolbarActions([
				BulkActionGroup::make([
					DeleteBulkAction::make(),
				]),
			]);
	}
}
