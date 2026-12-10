<?php

namespace App\Filament\Resources\Modul\Pages;

use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\Modul\ModulResource;

class EditModul extends EditRecord
{
    protected static string $resource = ModulResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\DeleteAction::make()];
    }
}
