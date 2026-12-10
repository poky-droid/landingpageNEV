<?php

namespace App\Filament\Resources\Modul\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Modul\ModulResource;

class CreateModul extends CreateRecord
{
    protected static string $resource = ModulResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
