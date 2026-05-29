<?php

namespace App\Filament\Resources\IdentificationTypes\Pages;

use App\Filament\Resources\IdentificationTypes\IdentificationTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIdentificationTypes extends ListRecords
{
    protected static string $resource = IdentificationTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
