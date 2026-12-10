<?php

namespace App\Filament\Resources\Anggota\Pages;

use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\Anggota\AnggotaResource;

class EditAnggota extends EditRecord
{
    protected static string $resource = AnggotaResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\DeleteAction::make()];
    }
}
