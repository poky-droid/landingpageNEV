<?php

namespace App\Filament\Resources\Jabatan\Pages;

use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\Jabatan\JabatanResource;

class EditJabatan extends EditRecord
{
    protected static string $resource = JabatanResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\DeleteAction::make()];
    }
}
