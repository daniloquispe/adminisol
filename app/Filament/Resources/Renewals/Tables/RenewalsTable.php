<?php

namespace App\Filament\Resources\Renewals\Tables;

use App\Actions\SendRenewalNotification;
use App\Mail\RenewalNotification;
use App\Models\BankAccount;
use App\Models\Contact;
use App\Models\Renewal;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

class RenewalsTable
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

	public static function configure(Table $table): Table
	{
		return $table
//			->recordClasses(fn(Renewal $record) => $record->is_overdue ? 'bg-red-100' : null)
			->columns([
				// Due date
				TextColumn::make('due_at')
					->description(fn(Renewal $record): string => $record->due_at->diffForHumans())
					->date(),
				// Customer
				TextColumn::make('customer.name'),
				// Total amount
				TextColumn::make('amount')
					->money('PEN'),
				// Status
				TextColumn::make('status')
					->badge(),
				// Contacts (as list of avatars)
				ImageColumn::make('customer.activeBillingContacts.avatar_filename')
					->label('Notify to')
					->circular()
					->stacked()
					->defaultImageUrl(fn(?Contact $contact) => $contact?->default_avatar_filename)
					->extraImgAttributes(fn(Renewal $renewal) => $renewal->customer->activeBillingContacts()->count() ? [] : ['style' => 'display: none']),
			])
			->filters([
				// Filter by customer
				SelectFilter::make('customer_id')
					->label('Customer')
					->relationship('customer', 'name')
					->searchable(),
			])
			->recordActions([
				// Notify by e-mail
				Action::make('notify')
					->icon('heroicon-o-envelope')
					->modalContent(function (Renewal $record)
					{
						$bankAccounts = static::getBankAccounts();

						return new HtmlString((new RenewalNotification('[contact name]', $record, $bankAccounts))->render());
					})
//					->action(fn (Renewal $record) => (new SendRenewalNotification())->execute($record))
					->action(function (SendRenewalNotification $notifyAction, Renewal $record)
					{
						$notifyAction->execute($record, static::getBankAccounts());

						// Notification
						Notification::make()
							->title('Sent')
							->body('Notification sent to customer contacts')
							->success()
							->send();
					})
					->disabled(fn(Renewal $record): bool => $record->customer->activeBillingContacts()->doesntExist())
					->requiresConfirmation()
					->modalDescription('Here is an e-mail notification preview:')
					->modalWidth(/*MaxWidth::FiveExtraLarge*/Width::FiveExtraLarge)
					->modalSubmitActionLabel('Send notification'),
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
