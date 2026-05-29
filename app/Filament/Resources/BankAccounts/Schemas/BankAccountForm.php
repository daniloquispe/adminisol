<?php

namespace App\Filament\Resources\BankAccounts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BankAccountForm
{
	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				// Bank
				Select::make('bank_id')
					->relationship('bank', 'name')
					->required(),
				// Currency
				Select::make('currency_id')
					->relationship('currency', 'name')
					->required(),
				// Account number
				TextInput::make('number')
					->label('Account number')
					->maxLength(20)
					->required()
					->unique(ignoreRecord: true),
				// CCI
				TextInput::make('cci')
					->label('CCI')
					->length(25)
					->unique(ignoreRecord: true),
				// IBAN
				TextInput::make('iban')
					->label('IBAN')
					->length(34)
					->unique(ignoreRecord: true),
				// Enabled?
				Toggle::make('is_active')
					->default(true)
					->label('Is active?')
			]);
	}
}
