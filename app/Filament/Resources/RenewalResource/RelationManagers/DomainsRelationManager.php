<?php

namespace App\Filament\Resources\RenewalResource\RelationManagers;

use App\Models\Domain;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DomainsRelationManager extends RelationManager
{
    protected static string $relationship = 'domains';

	protected static ?string $icon = 'heroicon-o-globe-alt';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('amount')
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
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('pivot.amount')
					->label('Amount (year)')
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
							->afterStateUpdated(fn(Set $set) => $set('amount', 65.00)),
						TextInput::make('amount')
							->label('Amount (year)')
							->prefix('PEN')
							->numeric()
							->step(0.01)
							->minValue(0)
							->required()
							->default(65.00),
					])
					->recordSelectOptionsQuery(fn(Builder $query): Builder => $query
						->where('client_id', $this->getOwnerRecord()->customer_id)),
            ])
            ->actions([
				Tables\Actions\EditAction::make()
					->mutateRecordDataUsing(function (array $data, Domain $record): array {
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
