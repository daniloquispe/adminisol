<?php

namespace App\Filament\Resources\PeruDistricts\Pages;

use App\Filament\Resources\PeruDistricts\PeruDistrictResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPeruDistricts extends ListRecords
{
    protected static string $resource = PeruDistrictResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
