<?php

namespace App\Filament\Resources\Departemen\Pages;

use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Departemen\DepartemenResource;

class ListDepartemen extends ListRecords
{
    protected static string $resource = DepartemenResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\CreateAction::make()];
    }
}
