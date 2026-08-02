<?php

namespace App\Filament\Resources\Organizations\Pages;

use App\Filament\Resources\Organizations\OrganizationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListOrganizations extends ListRecords
{
    protected static string $resource = OrganizationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

	public function getTabs(): array
	{
		return [
			'customers' => Tab::make('Customers')
				->modifyQueryUsing(fn(Builder $query) => $query->customers()),
			'vendors' => Tab::make('Vendors')
				->modifyQueryUsing(fn(Builder $query) => $query->vendors()),
			'prospects' => Tab::make('Prospects')
				->modifyQueryUsing(fn(Builder $query) => $query->prospects()),
			'all' => Tab::make('All'),
		];
	}
}
