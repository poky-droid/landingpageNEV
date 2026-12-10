<?php

namespace App\Filament\Resources\Sponsors\Pages;

use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Sponsors\SponsorResource;

class ListSponsors extends ListRecords
{
    protected static string $resource = SponsorResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\CreateAction::make()];
    }
}
