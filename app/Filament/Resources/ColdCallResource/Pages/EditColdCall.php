<?php

namespace App\Filament\Resources\ColdCallResource\Pages;

use App\Filament\Resources\ColdCallResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditColdCall extends EditRecord
{
    protected static string $resource = ColdCallResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
