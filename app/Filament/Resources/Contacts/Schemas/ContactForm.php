<?php

namespace App\Filament\Resources\Contacts\Schemas;

use App\Enums\ContactStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactForm
{
	/**
	 * @todo Refactor this method (for contacts)
	 */
	public static function statuses(): array
	{
		return collect(ContactStatus::cases())->pluck('name', 'value')->toArray();
	}

	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				Group::make([
					// Basic info
					Section::make('Basic info')
						->columns()
						->schema([
							// Last name
							TextInput::make('last_name')
								->required(),
							// First name
							TextInput::make('first_name')
								->required(),
							// Status
							Select::make('status')
								->options(self::statuses())
								->required(),
							// Notes
							Textarea::make('notes')
								->autosize(),
						]),
					// Personal info
					Section::make('Personal info')
						->columns()
						->schema([
							// Nickname
							TextInput::make('nickname'),
							// Identity document
							TextInput::make('identity_doc_number')
								->label('Identity document')
								->prefix('DNI')
								->maxLength(8),
							// Birthdate
							DatePicker::make('birthdate'),
						]),
				])
				->columnSpan(3),
				// Avatar
				Section::make('Avatar')
					->columnSpan(1)
					->schema([
						// Avatar
						FileUpload::make('avatar_filename')
							->label('Select or edit avatar')
							->image()
							->avatar()
							->imageEditor()
							->directory('avatars'),
					]),
			])
			->columns([
				'default' => 1,
				'lg' => 4
			]);
	}
}
