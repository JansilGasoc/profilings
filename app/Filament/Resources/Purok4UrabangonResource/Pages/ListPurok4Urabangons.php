<?php

namespace App\Filament\Resources\Purok4UrabangonResource\Pages;

use App\Filament\Resources\Purok4UrabangonResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPurok4Urabangons extends ListRecords
{
    protected static string $resource = Purok4UrabangonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
