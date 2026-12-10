<?php

namespace App\Filament\Resources\Divisi\Pages;

use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\Divisi\DivisiResource;

class EditDivisi extends EditRecord
{
    protected static string $resource = DivisiResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\DeleteAction::make()];
    }
}
