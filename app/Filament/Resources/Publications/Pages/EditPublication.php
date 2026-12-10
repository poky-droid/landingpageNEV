<?php

namespace App\Filament\Resources\Publications\Pages;

use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\Publications\PublicationResource;

class EditPublication extends EditRecord
{
    protected static string $resource = PublicationResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\DeleteAction::make()];
    }
}
