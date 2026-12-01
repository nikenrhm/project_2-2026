<?php

namespace App\Filament\Admin\Resources\TowingDriverResource\Pages;


use App\Filament\Admin\Resources\TowingDriverResource;

use Filament\Actions;

use Filament\Resources\Pages\ListRecords;



class ListTowingDrivers extends ListRecords
{

    protected static string $resource = TowingDriverResource::class;



    protected function getHeaderActions(): array
    {

        return [

            Actions\CreateAction::make(),

        ];

    }

}