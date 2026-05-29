<?php

namespace App\Filament\Resources\Organizations\Tables;

use App\Models\Contact;
use App\Models\Organization;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrganizationsTable
{
	public static function configure(Table $table): Table
	{
		return $table
			// Order by name
			->modifyQueryUsing(fn(Builder $query) => $query->with('activeContacts:first_name,last_name,avatar_filename')->orderBy('name'))
			->columns([
				// Name
				TextColumn::make('name')
					->description(fn(Organization $organization) => $organization->legal_name)
					->weight(FontWeight::Bold)
					->searchable(),
				// Active?
				IconColumn::make('is_enabled')
					->boolean()
					->label('Active?'),
				// Contacts (as avatars list)
				ImageColumn::make('activeContacts.avatar_filename')
					->circular()
					->stacked()
					->defaultImageUrl(fn(?Contact $contact) => $contact ? $contact->default_avatar_filename : '')
					->extraImgAttributes(fn(Organization $organization) => $organization->contacts()->count() ? [] : ['style' => 'display: none']),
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
