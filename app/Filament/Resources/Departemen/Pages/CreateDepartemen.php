<?php

namespace App\Filament\Resources\Departemen\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Departemen\DepartemenResource;

class CreateDepartemen extends CreateRecord
{
    protected static string $resource = DepartemenResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
