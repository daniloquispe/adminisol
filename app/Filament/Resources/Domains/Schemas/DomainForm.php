<?php

namespace App\Filament\Resources\Domains\Schemas;

use App\Enums\DomainStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DomainForm
{
	/**
	 * @todo Refactor this method (for domains)
	 */
	private static function statuses(): array
	{
		return collect(DomainStatus::cases())->pluck('name', 'value')->toArray();
	}

	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				// External?
				Toggle::make('is_external')
					->label('Is an external domain?')
					->helperText('External domain are managed by 3rd-party domain vendors, not by us')
					->columnSpanFull(),
				// Basic info
				Section::make('Basic info')
					->columnSpanFull()
					->columns()
					->schema([
						// Domain name
						TextInput::make('name')
							->label('Domain name')
							->required(),
						// Client
						Select::make('client_id')
							->relationship('customer', 'name')
							->required()
							->searchable()
							->preload(),
						// Status
						Select::make('status')
							->options(self::statuses())
							->required(),
						// Notes
						Textarea::make('Notes')
							->autosize(),
					]),
				// Key dates
				Section::make('Key dates')
					->columnSpanFull()
					->columns(3)
					->schema([
						// Registration date
						DatePicker::make('registered_at')
							->maxDate(now()),
						// Expiration date
						DatePicker::make('expiring_at'),
						// Cancellation/termination date
						DatePicker::make('cancelled_at')
							->maxDate(now()),
					]),
			]);
	}
}
