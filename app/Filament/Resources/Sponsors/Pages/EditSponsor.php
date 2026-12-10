<?php

namespace App\Filament\Resources\Sponsors\Pages;

use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\Sponsors\SponsorResource;

class EditSponsor extends EditRecord
{
    protected static string $resource = SponsorResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\DeleteAction::make()];
    }
}
