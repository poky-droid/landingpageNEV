<?php

namespace App\Filament\Resources\Departemen\Pages;

use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\Departemen\DepartemenResource;

class EditDepartemen extends EditRecord
{
    protected static string $resource = DepartemenResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\DeleteAction::make()];
    }
}
