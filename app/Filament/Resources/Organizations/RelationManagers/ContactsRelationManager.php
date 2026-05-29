<?php

namespace App\Filament\Resources\Organizations\RelationManagers;

use App\Filament\Resources\Contacts\ContactResource;
use App\Models\Contact;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;

class ContactsRelationManager extends RelationManager
{
    protected static string $relationship = 'contacts';

	/**
	 * @todo New in Filament 5, not present in Filament 3, could be deleted?
	 */
	protected static ?string $relatedResource = ContactResource::class;

	private static function pivotFormSchema(): array
	{
		return [
			// Job title
			TextInput::make('title')
				->label('Job title'),
			// E-mail
			TextInput::make('email')
				->label('Business e-mail')
				->helperText('This e-mail can receive automated notifications (i.e. hosting or domain due dates)')
				->email(),
			// Owner?
			Toggle::make('is_owner')
				->label('Is owner contact?'),
			// Billing contact
			Toggle::make('is_billing')
				->label('Is billing contact?'),
		];
	}

    public function form(Schema $schema): Schema
    {
		return $schema->components(self::pivotFormSchema());
    }

    public function table(Table $table): Table
    {
        return $table
			->description('List of contacts working on this organization')
			->recordTitle(fn(Contact $contact) => $contact->last_and_first_name)
            ->columns([
				// Avatar
				Tables\Columns\ImageColumn::make('avatar_filename')
					->label('Avatar')
					->circular()
					->defaultImageUrl(fn(Contact $contact) => $contact->default_avatar_filename)
					->extraImgAttributes(fn(Contact $contact) => ['alt' => "{$contact->first_name}'s avatar"]),
				// Full name and job title
                Tables\Columns\TextColumn::make('last_and_first_name')
					->label('Full name')
					->description(fn(Contact $contact) => $contact->pivot->title)
					->weight(FontWeight::Bold)
					->sortable()
					->searchable(),
				// E-mail
				Tables\Columns\TextColumn::make('email')
					->label('E-mail')
					->sortable()
					->searchable(),
				// Owner contact?
				Tables\Columns\IconColumn::make('is_owner')
					->boolean()
					->label('Owner?'),
				// Billing contact?
				Tables\Columns\IconColumn::make('is_billing')
					->boolean()
					->label('Billing?'),
            ])
            ->filters([
				// Filter by status
				Tables\Filters\SelectFilter::make('status')
					->options(ContactResource::statuses()),
            ])
            ->headerActions([
				AttachAction::make()
					->schema(fn(AttachAction $action) => array_merge([$action->getRecordSelect()], self::pivotFormSchema())),
            ])
            ->recordActions([
				EditAction::make(),
				DetachAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
					DetachBulkAction::make(),
                ]),
            ]);
    }
}
