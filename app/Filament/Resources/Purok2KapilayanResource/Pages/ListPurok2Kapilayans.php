<?php

namespace App\Filament\Resources\Purok2KapilayanResource\Pages;

use App\Filament\Resources\Purok2KapilayanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPurok2Kapilayans extends ListRecords
{
    protected static string $resource = Purok2KapilayanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
