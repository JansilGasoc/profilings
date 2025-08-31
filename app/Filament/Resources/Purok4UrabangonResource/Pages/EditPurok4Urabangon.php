<?php

namespace App\Filament\Resources\Purok4UrabangonResource\Pages;

use App\Filament\Resources\Purok4UrabangonResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPurok4Urabangon extends EditRecord
{
    protected static string $resource = Purok4UrabangonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
