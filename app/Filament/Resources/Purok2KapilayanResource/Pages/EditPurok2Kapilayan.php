<?php

namespace App\Filament\Resources\Purok2KapilayanResource\Pages;

use App\Filament\Resources\Purok2KapilayanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPurok2Kapilayan extends EditRecord
{
    protected static string $resource = Purok2KapilayanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
