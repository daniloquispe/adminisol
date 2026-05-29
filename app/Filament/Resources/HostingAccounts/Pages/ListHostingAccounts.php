<?php

namespace App\Filament\Resources\HostingAccounts\Pages;

use App\Filament\Resources\HostingAccounts\HostingAccountResource;
use App\Services\WhmService;
use Filament\Actions;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;

class ListHostingAccounts extends ListRecords
{
    protected static string $resource = HostingAccountResource::class;

    protected function getHeaderActions(): array
    {
        return [
			// Create
            Actions\CreateAction::make(),
			// Import from WHM
			Actions\Action::make('importFromWhm')
				->label('Import from WHM')
				->form([
					TextInput::make('domain')
						->label('cPanel account\'s main domain')
						->helperText('Must exist in your WHM account'),
				])
				->action(function (array $data)
				{
					$domain = $data['domain'];

					$accountInfo = (new WhmService())->account($domain);

					Actions\Action::make('preview')
						->label('Preview')
						->form([
							TextInput::make('plan')
							->label($accountInfo[0]['plan'])
						])
						->action(function (array $data)
						{
							;
						});
				}),
        ];
    }
}
