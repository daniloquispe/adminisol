<?php

namespace App\Filament\Resources\Banks\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BankForm
{
	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				// Name
				TextInput::make('name')
					->required()
					->unique(ignoreRecord: true),
				// SWIFT code
				TextInput::make('swift')
					->label('SWIFT code')
					->unique(ignoreRecord: true),
				// Enabled?
				Checkbox::make('is_enabled')
					->default(true)
					->label('Is active?')
			]);
	}
}
