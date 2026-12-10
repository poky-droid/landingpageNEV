<?php

namespace App\Filament\Resources\Agenda\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Agenda\AgendaResource;

class CreateAgenda extends CreateRecord
{
    protected static string $resource = AgendaResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
