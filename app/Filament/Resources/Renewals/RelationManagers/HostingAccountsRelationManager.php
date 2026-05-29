<?php

namespace App\Filament\Resources\Renewals\RelationManagers;

use App\Filament\Resources\HostingAccounts\HostingAccountResource;
use App\Models\HostingAccount;
use BackedEnum;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HostingAccountsRelationManager extends RelationManager
{
    protected static string $relationship = 'hostingAccounts';

	/**
	 * @todo New in Filament 5, not present in Filament 3, could be deleted?
	 */
	protected static ?string $relatedResource = HostingAccountResource::class;

	protected static string|null|BackedEnum $icon = Heroicon::OutlinedServer;

	public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
					->label('Domain'),
				TextColumn::make('plan.name'),
				TextColumn::make('amount')
					->label('Amount (year)')
					->description(fn(HostingAccount $record): string => 'List price: PEN ' . $record->plan->price_year)
					->money('PEN'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
//                Tables\Actions\CreateAction::make(),
				AssociateAction::make(),
            ])
            ->recordActions([
//                Tables\Actions\EditAction::make(),
//                Tables\Actions\DeleteAction::make(),
				DissociateAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
//                    Tables\Actions\DeleteBulkAction::make(),
					DissociateBulkAction::make(),
                ]),
            ]);
    }
}
