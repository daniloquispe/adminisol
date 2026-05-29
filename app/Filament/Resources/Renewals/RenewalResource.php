<?php

namespace App\Filament\Resources\Renewals;

use App\Actions\SendRenewalNotification;
use App\Filament\Resources\Renewals\Pages\CreateRenewal;
use App\Filament\Resources\Renewals\Pages\EditRenewal;
use App\Filament\Resources\Renewals\Pages\ListRenewals;
use App\Filament\Resources\Renewals\RelationManagers\DomainsRelationManager;
use App\Filament\Resources\Renewals\RelationManagers\HostingAccountsRelationManager;
use App\Filament\Resources\Renewals\Schemas\RenewalForm;
use App\Filament\Resources\Renewals\Tables\RenewalsTable;
use App\Mail\RenewalNotification;
use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\Contact;
use App\Models\Renewal;
use BackedEnum;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Enums\MaxWidth;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

class RenewalResource extends Resource
{
    protected static ?string $model = Renewal::class;

	protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;

	/**
	 * Get a list of enabled bank accounts.
	 *
	 * You can specify a bank ID via the $bankId parameter or use NULL for a complete accounts list.
	 *
	 * @param int|null $bankId
	 * @return Collection<BankAccount>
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

    public static function form(Schema $schema): Schema
    {
        return RenewalForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RenewalsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
			DomainsRelationManager::class,
			HostingAccountsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRenewals::route('/'),
            'create' => CreateRenewal::route('/create'),
            'edit' => EditRenewal::route('/{record}/edit'),
        ];
    }
}
