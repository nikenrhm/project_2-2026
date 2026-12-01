<?php

namespace App\Filament\Admin\Resources;


use App\Models\TowingService;

use App\Filament\Admin\Resources\TowingServiceResource\Pages;


use Filament\Forms;

use Filament\Forms\Form;

use Filament\Resources\Resource;

use Filament\Tables;

use Filament\Tables\Table;



class TowingServiceResource extends Resource
{

    protected static ?string $model = TowingService::class;



    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';



    protected static ?string $navigationGroup = 'Towing Management';



    protected static ?string $navigationLabel = 'Towing Services';




    public static function form(Form $form): Form
    {

        return $form
            ->schema([


                Forms\Components\Section::make('Service Information')
                    ->schema([


                        Forms\Components\TextInput::make('name')

                            ->label('Service Name')

                            ->required(),



                        Forms\Components\TextInput::make('price')

                            ->label('Price')

                            ->numeric()

                            ->prefix('Rp')

                            ->required(),




                        Forms\Components\Select::make('status')

                            ->options([

                                'active'=>'Active',

                                'inactive'=>'Inactive',

                            ])

                            ->default('active')

                            ->required(),




                        Forms\Components\Textarea::make('description')

                            ->columnSpanFull(),



                    ])

                    ->columns(2),


            ]);

    }





    public static function table(Table $table): Table
    {

        return $table
            ->columns([


                Tables\Columns\TextColumn::make('name')

                    ->label('Service')

                    ->searchable(),




                Tables\Columns\TextColumn::make('price')

                    ->label('Price')

                    ->money('IDR'),




                Tables\Columns\BadgeColumn::make('status')

                    ->colors([

                        'success'=>'active',

                        'danger'=>'inactive',

                    ]),


            ])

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

            'index'=>Pages\ListTowingServices::route('/'),

            'create'=>Pages\CreateTowingService::route('/create'),

            'edit'=>Pages\EditTowingService::route('/{record}/edit'),

        ];

    }

}