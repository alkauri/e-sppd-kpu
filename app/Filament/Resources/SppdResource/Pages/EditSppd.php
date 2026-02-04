<?php

namespace App\Filament\Resources\SppdResource\Pages;

use App\Filament\Resources\SppdResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSppd extends EditRecord
{
    protected static string $resource = SppdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
