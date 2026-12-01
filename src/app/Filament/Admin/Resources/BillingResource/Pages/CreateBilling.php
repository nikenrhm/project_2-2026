<?php

namespace App\Filament\Admin\Resources\BillingResource\Pages;

use App\Filament\Admin\Resources\BillingResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBilling extends CreateRecord
{
    protected static string $resource = BillingResource::class;
}
