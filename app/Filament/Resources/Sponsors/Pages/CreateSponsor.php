<?php

namespace App\Filament\Resources\Sponsors\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Sponsors\SponsorResource;

class CreateSponsor extends CreateRecord
{
    protected static string $resource = SponsorResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
