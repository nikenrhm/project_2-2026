<?php

namespace App\Filament\Admin\Resources\BillingItemResource\Pages;

use App\Filament\Admin\Resources\BillingItemResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBillingItem extends EditRecord
{
    protected static string $resource = BillingItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
