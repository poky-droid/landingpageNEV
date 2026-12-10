<?php

namespace App\Filament\Resources\Agenda\Pages;

use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Agenda\AgendaResource;

class ListAgenda extends ListRecords
{
    protected static string $resource = AgendaResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\CreateAction::make()];
    }
}
