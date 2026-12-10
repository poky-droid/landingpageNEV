<?php

namespace App\Filament\Resources\Anggota\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Anggota\AnggotaResource;

class CreateAnggota extends CreateRecord
{
    protected static string $resource = AnggotaResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
