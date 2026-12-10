<?php

namespace App\Filament\Resources\Publications\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Publications\PublicationResource;

class CreatePublication extends CreateRecord
{
    protected static string $resource = PublicationResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
