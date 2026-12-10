<?php

namespace App\Filament\Resources\Divisi\Pages;

use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Divisi\DivisiResource;

class ListDivisi extends ListRecords
{
    protected static string $resource = DivisiResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\CreateAction::make()];
    }
}
