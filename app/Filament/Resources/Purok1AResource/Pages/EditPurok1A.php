<?php

namespace App\Filament\Resources\Purok1AResource\Pages;

use App\Filament\Resources\Purok1AResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPurok1A extends EditRecord
{
    protected static string $resource = Purok1AResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
