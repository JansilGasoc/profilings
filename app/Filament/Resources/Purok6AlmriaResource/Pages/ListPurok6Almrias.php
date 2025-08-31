<?php

namespace App\Filament\Resources\Purok6AlmriaResource\Pages;

use App\Filament\Resources\Purok6AlmriaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPurok6Almrias extends ListRecords
{
    protected static string $resource = Purok6AlmriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
