<?php

namespace App\Filament\Resources\RenewalResource\RelationManagers;

use App\Models\HostingAccount;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HostingAccountsRelationManager extends RelationManager
{
    protected static string $relationship = 'hostingAccounts';

	protected static ?string $icon = 'heroicon-o-server';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('amount')
                    ->label('Amount (year)')
                    ->prefix('PEN')
                    ->numeric()
                    ->step(0.01)
                    ->minValue(0)
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
					->label('Domain'),
				Tables\Columns\TextColumn::make('plan.name'),
				Tables\Columns\TextColumn::make('pivot.amount')
					->label('Amount (year)')
					->description(fn(HostingAccount $record): string => 'List price: PEN ' . $record->plan->price_year)
					->money('PEN'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
				AttachAction::make()
					->form(fn(AttachAction $action): array => [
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
						Forms\Components\TextInput::make('amount')
							->label('Amount (year)')
							->prefix('PEN')
							->numeric()
							->step(0.01)
							->minValue(0)
							->required()
							->default(0),
					])
					->recordSelectOptionsQuery(fn(Builder $query): Builder => $query
						->where('client_id', $this->getOwnerRecord()->customer_id)),
            ])
            ->actions([
				Tables\Actions\EditAction::make()
					->mutateRecordDataUsing(function (array $data, HostingAccount $record): array {
						$data['amount'] = $record->pivot->amount;

						return $data;
					}),
				Tables\Actions\DissociateAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
//                    Tables\Actions\DeleteBulkAction::make(),
					Tables\Actions\DissociateBulkAction::make(),
                ]),
            ]);
    }
}
