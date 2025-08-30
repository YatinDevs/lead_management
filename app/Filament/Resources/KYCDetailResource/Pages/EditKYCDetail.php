<?php

namespace App\Filament\Resources\KYCDetailResource\Pages;

use App\Filament\Resources\KYCDetailResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKYCDetail extends EditRecord
{
    protected static string $resource = KYCDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
