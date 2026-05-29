<?php

namespace App\Filament\Resources\Currencies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class CurrencyForm
{
	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				Section::make()
					->columnSpanFull()
					->columns()
					->schema([
						// Code (ISO 4217)
						TextInput::make('code')
							->required()
							->unique(ignoreRecord: true)
							->length(3)
							->autocapitalize()
							->helperText(new HtmlString('You can use <a href="https://es.wikipedia.org/wiki/ISO_4217" target="_blank">ISO 4217 standard codes</a> here')),
						// Name
						TextInput::make('name')
							->required()
							->maxLength(25),
					])
			]);
	}
}
