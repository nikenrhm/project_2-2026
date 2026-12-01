<?php

namespace App\Filament\Admin\Resources\CarComparisonResource\Pages;

use App\Filament\Admin\Resources\CarComparisonResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCarComparison extends EditRecord
{
    protected static string $resource = CarComparisonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
