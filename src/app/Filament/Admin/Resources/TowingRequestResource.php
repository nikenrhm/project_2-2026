<?php

namespace App\Filament\Admin\Resources;

use App\Models\Car;
use App\Models\TowingDriver;
use App\Models\TowingService;
use App\Models\TowingRequest;
use App\Filament\Admin\Resources\TowingRequestResource\Pages;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TowingRequestResource extends Resource
{
    protected static ?string $model = TowingRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationGroup = 'Towing Management';

    protected static ?string $navigationLabel = 'Towing Requests';

    public static function form(Form $form): Form
    {
        return $form->schema([

            // CUSTOMER INFORMATION
            Forms\Components\Section::make('Customer Information')
                ->schema([

                    Forms\Components\TextInput::make('customer_name')
                        ->label('Customer Name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('phone')
                        ->label('Phone')
                        ->tel()
                        ->required()
                        ->maxLength(50),

                ])
                ->columns(2),

            // VEHICLE & TOWING
            Forms\Components\Section::make('Vehicle & Towing')
                ->schema([

                    Forms\Components\Select::make('car_id')
                        ->label('Vehicle')
                        ->options(fn () => Car::query()
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all()
                        )
                        ->placeholder('Select Vehicle')
                        ->native()
                        ->nullable(),

                    Forms\Components\Select::make('towing_service_id')
                        ->label('Service')
                        ->options(fn () => TowingService::query()
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all()
                        )
                        ->placeholder('Select Towing Service')
                        ->native()
                        ->required(),

                    Forms\Components\Select::make('towing_driver_id')
                        ->label('Driver')
                        ->options(fn () => TowingDriver::query()
                            ->orderBy('name')
                            ->get()
                            ->mapWithKeys(fn ($driver) => [
                                $driver->id => $driver->name .
                                    ' (' . ucfirst($driver->status) . ')'
                            ])
                            ->all()
                        )
                        ->placeholder('Select Driver')
                        ->native()
                        ->nullable(),

                ])
                ->columns(3),

            // LOCATION DETAIL
            Forms\Components\Section::make('Location Detail')
                ->schema([

                    Forms\Components\Textarea::make('location')
                        ->label('Pickup Location')
                        ->required()
                        ->rows(3),

                    Forms\Components\Textarea::make('destination')
                        ->label('Destination')
                        ->rows(3),

                    Forms\Components\Textarea::make('description')
                        ->label('Problem Description')
                        ->rows(3)
                        ->columnSpanFull(),

                ])
                ->columns(2),

            // STATUS & PRICE
            Forms\Components\Section::make('Status & Price')
                ->schema([

                    Forms\Components\Select::make('status')
                        ->label('Towing Request Status')
                        ->options([

                            'pending' => 'Pending',
                            'assigned' => 'ACC / Driver Assigned',
                            'on_the_way' => 'On The Way',
                            'arrived' => 'Arrived',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',

                        ])
                        ->placeholder('Select Request Status')
                        ->native()
                        ->default('pending')
                        ->required(),

                    Forms\Components\TextInput::make('price')
                        ->label('Service Price')
                        ->numeric()
                        ->minValue(0)
                        ->prefix('Rp'),

                ])
                ->columns(2),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable(),

                Tables\Columns\TextColumn::make('car.name')
                    ->label('Vehicle')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('towingService.name')
                    ->label('Service')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('towingDriver.name')
                    ->label('Driver')
                    ->placeholder('Not Assigned'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'assigned' => 'ACC / Driver Assigned',
                        'on_the_way' => 'On The Way',
                        'arrived' => 'Arrived',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                        default => ucfirst(str_replace('_', ' ', $state ?? '-')),
                    })
                    ->colors([

                        'warning' => 'pending',
                        'info' => 'assigned',
                        'primary' => 'on_the_way',
                        'success' => ['arrived', 'completed'],
                        'danger' => 'cancelled',

                    ]),

                Tables\Columns\TextColumn::make('price')
                    ->label('Price')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

            ])
            ->defaultSort('created_at', 'desc')
            ->actions([

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),

            ])
            ->bulkActions([

                Tables\Actions\BulkActionGroup::make([

                    Tables\Actions\DeleteBulkAction::make(),

                ]),

            ]);
    }

    public static function getPages(): array
    {
        return [

            'index' => Pages\ListTowingRequests::route('/'),

            'create' => Pages\CreateTowingRequest::route('/create'),

            'edit' => Pages\EditTowingRequest::route('/{record}/edit'),

        ];
    }
}
