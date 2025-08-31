<?php

namespace App\Filament\Resources\Purok8SanMiguelResource\Pages;

use App\Filament\Resources\Purok8SanMiguelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPurok8SanMiguels extends ListRecords
{
    protected static string $resource = Purok8SanMiguelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
