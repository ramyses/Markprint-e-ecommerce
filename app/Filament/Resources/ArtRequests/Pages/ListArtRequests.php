<?php

namespace App\Filament\Resources\ArtRequests\Pages;

use App\Filament\Resources\ArtRequests\ArtRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListArtRequests extends ListRecords
{
    protected static string $resource = ArtRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
