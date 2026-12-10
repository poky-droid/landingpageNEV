<?php

namespace App\Filament\Resources\News\Pages;

use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\News\NewsResource;

class EditNews extends EditRecord
{
    protected static string $resource = NewsResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\DeleteAction::make()];
    }
}
