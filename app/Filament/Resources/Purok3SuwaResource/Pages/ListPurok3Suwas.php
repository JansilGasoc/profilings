<?php

namespace App\Filament\Resources\Purok3SuwaResource\Pages;

use App\Filament\Resources\Purok3SuwaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPurok3Suwas extends ListRecords
{
    protected static string $resource = Purok3SuwaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
