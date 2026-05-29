<?php

namespace App\Filament\Resources\PeruProvinces\Pages;

use App\Filament\Resources\PeruProvinces\PeruProvinceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPeruProvince extends EditRecord
{
    protected static string $resource = PeruProvinceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
