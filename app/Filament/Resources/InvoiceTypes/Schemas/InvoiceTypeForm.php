<?php

namespace App\Filament\Resources\InvoiceTypes\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class InvoiceTypeForm
{
	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				// Code (SUNAT)
				TextInput::make('code')
					->required()
					->unique(ignoreRecord: true)
					->length(2)
					->autocapitalize()
					->helperText('Check SUNAT official tables'),
				// Name
				TextInput::make('name')
					->required()
					->maxLength(25),
				// Has tax?
				Checkbox::make('has_tax')
					->default(true)
					->label('Has tax?'),
				// Enabled?
				Toggle::make('is_active')
					->default(true)
					->label('Is active?'),
			]);
	}
}
