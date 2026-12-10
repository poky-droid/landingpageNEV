<?php

namespace App\Filament\Resources\Anggota\Pages;

use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Anggota\AnggotaResource;

class ListAnggota extends ListRecords
{
    protected static string $resource = AnggotaResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\CreateAction::make()];
    }
}
