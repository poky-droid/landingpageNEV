<?php

namespace App\Filament\Resources\News\Pages;

use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\News\NewsResource;

class ListNews extends ListRecords
{
    protected static string $resource = NewsResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\CreateAction::make()];
    }
}
