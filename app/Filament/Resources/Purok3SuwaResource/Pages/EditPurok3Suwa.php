<?php

namespace App\Filament\Resources\Purok3SuwaResource\Pages;

use App\Filament\Resources\Purok3SuwaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPurok3Suwa extends EditRecord
{
    protected static string $resource = Purok3SuwaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
