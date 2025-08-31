<?php

namespace App\Filament\Resources\Purok1Resource\Pages;

use App\Filament\Resources\Purok1Resource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPurok1s extends ListRecords
{
    protected static string $resource = Purok1Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
