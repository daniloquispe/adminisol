<?php

namespace App\Filament\Resources\HostingPlanTypes\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HostingPlanTypeForm
{
	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				// Order number
				TextInput::make('order')
					->numeric(),
				// Name
				TextInput::make('name')
					->required(),
				// Description
				TextInput::make('description')
					->required(),
				// Base color
				ColorPicker::make('color')
					->label('Base color')
					->helperText('HTML hex format (#rrggbb)'),
				// Enabled?
				Checkbox::make('is_active')
					->default(true)
					->label('Is active?')
					->helperText('If not active, hosting plans of this type will be unavailable')
			]);
	}
}
