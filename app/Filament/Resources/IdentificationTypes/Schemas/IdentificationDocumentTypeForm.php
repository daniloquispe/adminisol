<?php

namespace App\Filament\Resources\IdentificationTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class IdentificationDocumentTypeForm
{
	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				// Code (SUNAT)
				TextInput::make('code')
					->helperText('Check SUNAT official tables')
					->required()
					->unique(ignoreRecord: true)
					->length(1)
					->autocapitalize(),
				// Name
				TextInput::make('name')
					->required()
					->maxLength(25),
			]);
	}
}
