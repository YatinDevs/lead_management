<?php

namespace App\Filament\Resources\KYCDetailResource\Pages;

use App\Filament\Resources\KYCDetailResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKYCDetails extends ListRecords
{
    protected static string $resource = KYCDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
