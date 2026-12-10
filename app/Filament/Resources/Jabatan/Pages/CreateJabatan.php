<?php

namespace App\Filament\Resources\Jabatan\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Jabatan\JabatanResource;

class CreateJabatan extends CreateRecord
{
    protected static string $resource = JabatanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
