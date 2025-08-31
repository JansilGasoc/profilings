<?php

namespace App\Filament\Resources\Purok7BingconganResource\Pages;

use App\Filament\Resources\Purok7BingconganResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPurok7Bingcongan extends EditRecord
{
    protected static string $resource = Purok7BingconganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
