<?php

namespace App\Filament\Resources\Renewals\Schemas;

use App\Models\Bank;
use App\Models\BankAccount;
use Carbon\Carbon;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class RenewalForm
{
	/**
	 * Get a list of enabled bank accounts.
	 *
	 * You can specify a bank ID via the $bankId parameter or use NULL for a complete accounts list.
	 *
	 * @param int|null $bankId
	 * @return Collection<BankAccount>
	 *
	 * @todo Refactor this method (for renewals)
	 */
	private static function getBankAccounts(int|null $bankId = null): Collection
	{
		return BankAccount::query()
			->select(['id', 'bank_id', 'number'])
			->where('is_active', true)
			->when($bankId, fn(Builder $query) => $query->whereRelation('bank', 'id', $bankId))
			->with('bank:id,name')
			->get();
	}

	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				// Section: Basic info
				Section::make('Basic info')
					->columns()
					->schema([
						// Customer
						Select::make('customer_id')
							->label('Customer')
							->relationship('customer', 'name')
							->searchable()
							->required(),
						// Due date
						DatePicker::make('due_at')
							->required(),
					]),
				// Section: Key dates
				Section::make('Key dates')
					->columns(3)
					->visibleOn('edit')
					->schema([
						DatePicker::make('notification_sent_at')
							->maxDate(Carbon::today()),
						DatePicker::make('payment_verified_at')
							->maxDate(Carbon::today())
							->live(),
						DatePicker::make('renewed_at')
							->maxDate(Carbon::today()),
					]),
				// Section: Payment info
				Section::make('Payment info')
					->columns()
					->visibleOn('edit')
					->visible(fn(Get $get): bool => $get('payment_verified_at') !== null)
					->schema([
						// Bank
						Select::make('bank_id')
							->label('Bank')
							->options(Bank::all()->pluck('name', 'id'))
							->placeholder('No bank')
							->live()
							->dehydrated(false),
						// Bank account
						Select::make('bank_account_id')
							->label('Bank account')
							->helperText('Account must be active in bank accounts manager')
							->options(function (Get $get)
							{
								$bankId = $get('bank_id');

								return $bankId
									? static::getBankAccounts($bankId)->pluck('number', 'id')
									: [];
							})
							->disabled(fn(Get $get): bool => $get('bank_id') == null)
							->required(fn(Get $get): bool => $get('bank_id') != null),
					]),
			]);
	}
}
