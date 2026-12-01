<?php

namespace App\Filament\Admin\Resources\CarComparisonResource\Pages;

use App\Filament\Admin\Resources\CarComparisonResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCarComparisons extends ListRecords
{
    protected static string $resource = CarComparisonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
