<?php

namespace App\Filament\Resources\Purok10NewParadiseResource\Pages;

use App\Filament\Resources\Purok10NewParadiseResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPurok10NewParadises extends ListRecords
{
    protected static string $resource = Purok10NewParadiseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
