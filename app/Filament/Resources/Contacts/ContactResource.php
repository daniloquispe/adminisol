<?php

namespace App\Filament\Resources\Contacts;

use App\Enums\ContactStatus;
use App\Filament\Resources\Banks\Schemas\BankForm;
use App\Filament\Resources\Banks\Tables\BanksTable;
use App\Filament\Resources\Contacts\Pages\CreateContact;
use App\Filament\Resources\Contacts\Pages\EditContact;
use App\Filament\Resources\Contacts\Pages\ListContacts;
use App\Filament\Resources\Contacts\Pages\ViewContact;
use App\Filament\Resources\Contacts\RelationManagers\OrganizationsRelationManager;
use App\Filament\Resources\Contacts\Schemas\ContactForm;
use App\Filament\Resources\Contacts\Tables\ContactsTable;
use App\Models\Contact;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

	protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUser;

	public static function statuses(): array
	{
		return collect(ContactStatus::cases())->pluck('name', 'value')->toArray();
	}

	public static function form(Schema $schema): Schema
	{
		return ContactForm::configure($schema);
	}

	public static function table(Table $table): Table
	{
		return ContactsTable::configure($table);
	}

    public static function getRelations(): array
    {
        return [
			OrganizationsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContacts::route('/'),
            'create' => CreateContact::route('/create'),
			'view' => ViewContact::route('/{record}'),
            'edit' => EditContact::route('/{record}/edit'),
        ];
    }
}
