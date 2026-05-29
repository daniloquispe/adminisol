<?php

namespace App\Filament\Resources\Contacts\RelationManagers;

use App\Filament\Resources\Organizations\OrganizationResource;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class OrganizationsRelationManager extends RelationManager
{
    protected static string $relationship = 'organizations';

	/**
	 * @todo New in Filament 5, not present in Filament 3, could be deleted?
	 */
	protected static ?string $relatedResource = OrganizationResource::class;

	/**
	 * @todo Move to Schemas directory for Filament 5?
	 */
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

	/**
	 * @todo Move to Tables directory for Filament 5?
	 */
	public function table(Table $table): Table
    {
        return $table
			->description('List of organizations where this contact works')
            ->recordTitleAttribute('name')
            ->columns([
				Tables\Columns\TextColumn::make('title')
					->label('Job title'),
				Tables\Columns\TextColumn::make('name')
					->label('Organization'),
				Tables\Columns\TextColumn::make('email')
					->label('E-mail'),
				Tables\Columns\IconColumn::make('is_owner')
					->boolean()
					->label('Owner?'),
				Tables\Columns\IconColumn::make('is_billing')
					->boolean()
					->label('Billing?'),
            ])
            ->filters([
                //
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
