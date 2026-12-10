<?php

namespace App\Filament\Resources\Jabatan\Pages;

use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Jabatan\JabatanResource;

class ListJabatan extends ListRecords
{
    protected static string $resource = JabatanResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\CreateAction::make()];
    }
}
