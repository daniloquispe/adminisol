<?php

namespace App\Filament\Resources\IdentificationTypes\Pages;

use App\Filament\Resources\IdentificationTypes\IdentificationTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIdentificationType extends EditRecord
{
    protected static string $resource = IdentificationTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
