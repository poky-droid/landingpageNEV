<?php

namespace App\Filament\Resources\News\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\News\NewsResource;

class CreateNews extends CreateRecord
{
    protected static string $resource = NewsResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
