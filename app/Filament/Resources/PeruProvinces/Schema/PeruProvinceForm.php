<?php

namespace App\Filament\Resources\PeruProvinces\Schema;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PeruProvinceForm
{
	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				Section::make('Basic info')
					->columns(3)
					->schema([
						Select::make('department_id')
							->label('Department')
							->relationship('department', 'name')
							->searchable()
							->preload()
							->required(),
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
