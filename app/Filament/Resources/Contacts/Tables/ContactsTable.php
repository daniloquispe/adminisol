<?php

namespace App\Filament\Resources\Contacts\Tables;

use App\Enums\ContactStatus;
use App\Models\Contact;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ContactsTable
{
	/**
	 * @todo Refactor this method
	 */
	public static function statuses(): array
	{
		return collect(ContactStatus::cases())->pluck('name', 'value')->toArray();
	}

	public static function configure(Table $table): Table
	{
		return $table
			->modifyQueryUsing(fn(Builder $query) => $query->orderBy('last_name')->orderBy('first_name'))
			->columns([
				// Avatar
				ImageColumn::make('avatar_filename')
					->label('Avatar')
					->circular()
					->defaultImageUrl(fn(Contact $contact) => $contact->default_avatar_filename)
					->extraImgAttributes(fn(Contact $contact) => ['alt' => "{$contact->first_name}'s avatar"]),
				// Full name (last and first name)
				TextColumn::make('last_and_first_name')
					->label('Full name')
					->description(fn(Contact $contact) => $contact->nickname)
					->weight(FontWeight::Bold)
					->searchable(['last_name', 'first_name', 'nickname']),
				// Birthdate
				TextColumn::make('birthdate')
					->date()
					->searchable(),
				// Status
				TextColumn::make('status')
					->badge()
					->color(fn($state): string => match ($state)
					{
						ContactStatus::Active => 'success',
						ContactStatus::Inactive => 'warning',
						default => 'gray',
					})
					->formatStateUsing(fn($state) => $state->name),
			])
			->filters([
				// Filter by organization
				SelectFilter::make('organization_id')
					->label('Organization')
					->relationship('organizations', 'name')
					->searchable()
					->preload(),
				// Filter by status
				SelectFilter::make('status')
					->options(self::statuses()),
			])
			->recordActions([
				ViewAction::make(),
				EditAction::make(),
			])
			->toolbarActions([
				BulkActionGroup::make([
					DeleteBulkAction::make(),
				]),
			]);
	}
}
