<?php

namespace App\Filament\Resources\HostingPlans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HostingPlanForm
{
	public static function configure(Schema $schema): Schema
	{
		return $schema
			->columns(1)
			->components([
				// Enabled?
				Toggle::make('is_active')
					->label('Is active?')
					->default(true),
				// Basic info
				Section::make('Basic info')
					->columns()
					->schema([
						// Name
						TextInput::make('name')
							->label('Plan name')
							->maxLength(25)
							->required(),
						// Plan type
						Select::make('type_id')
							->relationship('type', 'name')
							->label('Plan type')
							->required(),
					]),
				// Technical info
				Section::make('Technical info')
					->columns()
					->schema([
						// Capacity
						Fieldset::make('Capacity')
							->schema([
								TextInput::make('capacity')
									->label('Value')
									->numeric()
									->required()
									->default(0),
								Select::make('capacity_unit')
									->label('Unit')
									->options(['GB', 'MB'])
									->required(),
							]),
						// Transfer speed
						Fieldset::make('Transfer speed')
							->schema([
								TextInput::make('transfer')
									->label('Value')
									->numeric()
									->required()
									->default(0),
								Select::make('transfer_unit')
									->label('Unit')
									->options(['Mbps'])
									->required(),
							]),
					]),
				// Price
				Section::make('Price')
					->columns()
					->schema([
						// Per year (PEN)
						TextInput::make('price_year')
							->label('Per year')
							->required()
							->numeric()
							->default(0)
							->prefix('PEN'),
						// Per month (PEN)
						TextInput::make('price_month')
							->label('Per month')
							->required()
							->numeric()
							->default(0)
							->prefix('PEN'),
					]),
			]);
	}
}
