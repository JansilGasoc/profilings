<?php

namespace App\Filament\Resources\Purok9BagongSilangResource\Pages;

use App\Filament\Resources\Purok9BagongSilangResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPurok9BagongSilangs extends ListRecords
{
    protected static string $resource = Purok9BagongSilangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
