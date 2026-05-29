<?php

namespace App\Filament\Resources\PeruDepartments\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PeruDepartmentForm
{
	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				Section::make('Basic info')
					->columns()
					->schema([
						TextInput::make('id')
							->label('ID')
							->required()
							->length(2),
						TextInput::make('name')
							->required(),
					]),
			]);
	}
}
