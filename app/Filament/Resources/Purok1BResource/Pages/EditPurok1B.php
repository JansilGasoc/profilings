<?php

namespace App\Filament\Resources\Purok1BResource\Pages;

use App\Filament\Resources\Purok1BResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPurok1B extends EditRecord
{
    protected static string $resource = Purok1BResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
