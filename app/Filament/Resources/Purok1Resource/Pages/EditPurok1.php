<?php

namespace App\Filament\Resources\Purok1Resource\Pages;

use App\Filament\Resources\Purok1Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPurok1 extends EditRecord
{
    protected static string $resource = Purok1Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
