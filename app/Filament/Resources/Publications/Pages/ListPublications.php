<?php

namespace App\Filament\Resources\Publications\Pages;

use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Publications\PublicationResource;

class ListPublications extends ListRecords
{
    protected static string $resource = PublicationResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\CreateAction::make()];
    }
}
