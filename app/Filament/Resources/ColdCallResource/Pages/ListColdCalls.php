<?php

namespace App\Filament\Resources\ColdCallResource\Pages;

use App\Filament\Resources\ColdCallResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListColdCalls extends ListRecords
{
    protected static string $resource = ColdCallResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
