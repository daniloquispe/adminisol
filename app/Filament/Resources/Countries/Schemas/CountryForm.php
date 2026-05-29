<?php

namespace App\Filament\Resources\Countries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CountryForm
{
	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				Section::make('Basic info')
					->columnSpanFull()
					->columns(3)
					->schema([
						TextInput::make('code_2')
							->required()
							->length(2),
						TextInput::make('code_3')
							->required()
							->length(3),
						TextInput::make('name')
							->required(),
					]),
			]);
	}
}
