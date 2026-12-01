<?php

namespace App\Filament\Admin\Resources\NegotiationResource\Pages;

use App\Filament\Admin\Resources\NegotiationResource;
use Filament\Resources\Pages\ListRecords;

class ListNegotiations extends ListRecords
{
    protected static string $resource = NegotiationResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
