<?php

namespace App\Filament\Resources\Agenda\Pages;

use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\Agenda\AgendaResource;

class EditAgenda extends EditRecord
{
    protected static string $resource = AgendaResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\DeleteAction::make()];
    }
}
