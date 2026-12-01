<?php

namespace App\Filament\Admin\Resources\TowingServiceResource\Pages;


use App\Filament\Admin\Resources\TowingServiceResource;

use Filament\Actions;

use Filament\Resources\Pages\ListRecords;



class ListTowingServices extends ListRecords
{

    protected static string $resource = TowingServiceResource::class;



    protected function getHeaderActions(): array
    {

        return [

            Actions\CreateAction::make(),

        ];

    }

}