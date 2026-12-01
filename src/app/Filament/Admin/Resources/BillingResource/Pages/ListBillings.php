<?php

namespace App\Filament\Admin\Resources\BillingResource\Pages;

use App\Filament\Admin\Resources\BillingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBillings extends ListRecords
{
    protected static string $resource = BillingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
