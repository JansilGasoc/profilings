<?php

namespace App\Filament\Resources\Purok6AlmriaResource\Pages;

use App\Filament\Resources\Purok6AlmriaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPurok6Almria extends EditRecord
{
    protected static string $resource = Purok6AlmriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
