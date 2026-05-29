<?php

namespace App\Filament\Resources\HostingAccounts\Schemas;

use App\Enums\HostingAccountStatus;
use App\Models\Domain;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HostingAccountForm
{
	private static function domains(): array
	{
		return Domain::query()
			->select(['id', 'name'])
			->orderBy('name')
			->pluck('name', 'id')
			->toArray();
	}

	/**
	 * @todo Refactor this method (for hosting accounts)
	 */
	private static function statuses(): array
	{
		return collect(HostingAccountStatus::cases())->pluck('name', 'value')->toArray();
	}

	public static function configure(Schema $schema): Schema
	{
		return $schema
			->columns(1)
			->components([
				// Basic info
				Section::make('Basic info')
					->columns()
					->schema([
						// Main domain
						Select::make('main_domain_id')
							->label('Main domain')
							->helperText('If account has multiple domains, this domain will be used for cPanel and Webmail URLs')
							->options(fn() => self::domains())
							->required()
							->searchable()
							->preload(),
						// Client
						Select::make('client_id')
							->relationship('customer', 'name')
							->required()
							->searchable()
							->preload(),
						// Hosting plan
						Select::make('plan_id')
							->relationship('plan', 'name')
							->required(),
						// Status
						Select::make('status')
							->options(self::statuses())
							->required(),
						// Notes
						Textarea::make('notes')
							->autosize(),
					]),
				// Custom URLs
				Section::make('Custom URLs')
					->description('In case you want to use custom (unique) URLs for cPanel and/or Webmail')
					->columns()
					->schema([
						// cPanel
						TextInput::make('cpanel_custom_url')
							->url()
							->label('cPanel')
							->helperText('Default: https://www.your-domain.com:2083'),
						// Webmail
						TextInput::make('webmail_custom_url')
							->url()
							->label('Webmail')
							->helperText('Default: https://www.your-domain.com:2096'),
					]),
				// Key dates
				Section::make('Key dates')
					->columns(3)
					->schema([
						// Registration
						DatePicker::make('registered_at')
							->maxDate(now()),
						// Expiration
						DatePicker::make('expiring_at'),
						// Termination
						DatePicker::make('terminated_at')
							->maxDate(now()),
					]),
			]);
	}
}
