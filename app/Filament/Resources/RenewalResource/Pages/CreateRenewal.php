<?php

namespace App\Filament\Resources\RenewalResource\Pages;

use App\Filament\Resources\RenewalResource;
use App\Models\Currency;
use Filament\Resources\Pages\CreateRecord;

class CreateRenewal extends CreateRecord
{
    protected static string $resource = RenewalResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['currency_id'] = Currency::query()
            ->where('code', 'PEN')
            ->firstOrFail()
            ->id;

        return $data;
    }
}
