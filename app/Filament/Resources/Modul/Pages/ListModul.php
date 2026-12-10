<?php

namespace App\Filament\Resources\Modul\Pages;

use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Modul\ModulResource;

class ListModul extends ListRecords
{
    protected static string $resource = ModulResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\CreateAction::make()];
    }
}
