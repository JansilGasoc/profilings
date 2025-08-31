<?php

namespace App\Filament\Resources\Purok5Resource\Pages;

use App\Filament\Resources\Purok5Resource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPurok5 extends EditRecord
{
    protected static string $resource = Purok5Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
