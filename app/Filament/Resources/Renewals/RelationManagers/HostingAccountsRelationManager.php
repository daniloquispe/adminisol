<?php

namespace App\Filament\Resources\Renewals\RelationManagers;

use App\Filament\Resources\HostingAccounts\HostingAccountResource;
use App\Models\HostingAccount;
use BackedEnum;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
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
                AttachAction::make()
                    ->schema(fn (AttachAction $action): array => [
                        $action->getRecordSelect()
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state): void {
                                $price = HostingAccount::query()
                                    ->with('plan')
                                    ->find($state)
                                    ?->plan
                                    ?->price_year;

                                if ($price !== null) {
                                    $set('amount', $price);
                                }
                            }),
                        TextInput::make('amount')
                            ->label('Amount (year)')
                            ->prefix('PEN')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->required()
                            ->default(0),
                    ])
                    ->recordSelectOptionsQuery(fn (Builder $query): Builder => $query
                        ->where('client_id', $this->getOwnerRecord()->customer_id)),
            ])
            ->recordActions([
                EditAction::make()
                    ->schema([
                        TextInput::make('amount')
                            ->label('Amount (year)')
                            ->prefix('PEN')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->required(),
                    ])
                    ->mutateRecordDataUsing(function (array $data, HostingAccount $record): array {
                        $data['amount'] = $record->pivot->amount;

                        return $data;
                    }),
                DetachAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make(),
                ]),
            ]);
    }
}
