<?php

namespace App\Filament\Resources\Purok1AResource\Pages;

use App\Filament\Resources\Purok1AResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPurok1AS extends ListRecords
{
    protected static string $resource = Purok1AResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
