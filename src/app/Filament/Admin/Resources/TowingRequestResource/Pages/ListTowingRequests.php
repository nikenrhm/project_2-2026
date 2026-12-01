<?php

namespace App\Filament\Admin\Resources\TowingRequestResource\Pages;


use App\Filament\Admin\Resources\TowingRequestResource;

use Filament\Actions;

use Filament\Resources\Pages\ListRecords;



class ListTowingRequests extends ListRecords
{

    protected static string $resource = TowingRequestResource::class;



    protected function getHeaderActions(): array
    {

        return [

            Actions\CreateAction::make(),

        ];

    }

}