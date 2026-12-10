<?php

namespace App\Filament\Resources\Divisi\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Divisi\DivisiResource;

class CreateDivisi extends CreateRecord
{
    protected static string $resource = DivisiResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
