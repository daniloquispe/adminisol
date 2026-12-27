<?php

namespace App\Filament\Resources\Renewals\RelationManagers;

use App\Filament\Resources\Domains\DomainResource;
use App\Models\Domain;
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
use Illuminate\Database\Eloquent\Builder;

class DomainsRelationManager extends RelationManager
{
    protected static string $relationship = 'domains';

	/**
	 * @todo New in Filament 5, not present in Filament 3, could be deleted?
	 */
	protected static ?string $relatedResource = DomainResource::class;

	protected static string|null|BackedEnum $icon = Heroicon::GlobeAlt;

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
                TextColumn::make('name'),
				TextColumn::make('amount')
					->label('Amount (year)')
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
                            ->afterStateUpdated(fn (Set $set) => $set('amount', 65)),
                        TextInput::make('amount')
                            ->label('Amount (year)')
                            ->prefix('PEN')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->required()
                            ->default(65),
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
                    ->mutateRecordDataUsing(function (array $data, Domain $record): array {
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
