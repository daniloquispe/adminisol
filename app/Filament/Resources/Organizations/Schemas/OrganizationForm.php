<?php

namespace App\Filament\Resources\Organizations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrganizationForm
{
	public static function configure(Schema $schema): Schema
	{
		return $schema
			->columns(1)
			->components([
				// Enabled?
				Toggle::make('is_enabled')
					->label('Active')
					->default(true),
				// Basic info
				Section::make('Basic info')
					->columns()
					->schema([
						// Name
						TextInput::make('name')
							->required(),
						// Legal name
						TextInput::make('legal_name'),
						// Invoice type
						Select::make('invoice_type_id')
							->relationship('invoiceType', 'name')
							->searchable()
							->preload(),
						// Notes
						Textarea::make('notes')
							->autosize(),
					]),
				// Identification document
				Section::make('Identification document')
					->columns()
					->schema([
						// Type
						Select::make('id_doc_type_id')
							->relationship('identificationDocumentType', 'name')
							->label('Type'),
						// Number
						TextInput::make('id_doc_num')
							->label('Number'),
					]),
				// Key dates
				Section::make('Key dates')
					->description('Identify this organization as a client, vendor or prospecting assigning a start date')
					->columns(3)
					->schema([
						// Prospecting
						DatePicker::make('prospecting_at')
							->maxDate(now()),
						// As client
						DatePicker::make('as_client_at')
							->maxDate(now()),
						// As vendor
						DatePicker::make('as_vendor_at')
							->maxDate(now()),
					]),
			]);
	}
}
