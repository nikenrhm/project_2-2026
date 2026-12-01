<?php

namespace App\Filament\Admin\Resources;

use App\Models\TowingDriver;
use App\Filament\Admin\Resources\TowingDriverResource\Pages;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TowingDriverResource extends Resource
{
    protected static ?string $model = TowingDriver::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Towing Drivers';

    protected static ?string $navigationGroup = 'Towing Management';

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Driver Information')
                ->schema([

                    Forms\Components\TextInput::make('name')
                        ->label('Driver Name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('phone')
                        ->label('Phone Number')
                        ->tel()
                        ->nullable(),

                    Forms\Components\TextInput::make('vehicle_number')
                        ->label('Vehicle Number')
                        ->nullable(),

                    Forms\Components\TextInput::make('vehicle_type')
                        ->label('Towing Type')
                        ->placeholder('Flatbed / Truck / Carrier')
                        ->nullable(),

                    Forms\Components\Select::make('status')
                        ->label('Driver Status')
                        ->options([
                            'available' => 'Available',
                            'busy' => 'Busy',
                            'inactive' => 'Inactive',
                        ])
                        ->default('available')
                        ->required(),

                    Forms\Components\Textarea::make('notes')
                        ->label('Notes')
                        ->columnSpanFull(),

                ])
                ->columns(2),

            Forms\Components\Section::make('Driver Login Account')
                ->description('Buat akun login untuk Driver.')
                ->schema([

                    Forms\Components\TextInput::make('account_email')
                        ->label('Login Email')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->rules(['unique:users,email']),

                    Forms\Components\TextInput::make('account_password')
                        ->label('Password')
                        ->password()
                        ->revealable()
                        ->required()
                        ->minLength(8)
                        ->rules(['confirmed']),

                    Forms\Components\TextInput::make('account_password_confirmation')
                        ->label('Confirm Password')
                        ->password()
                        ->revealable()
                        ->required(),

                ])
                ->columns(2)
                ->visibleOn('create'),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('name')
                    ->label('Driver')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('Login Email')
                    ->placeholder('Belum terhubung'),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone'),

                Tables\Columns\TextColumn::make('vehicle_number')
                    ->label('Vehicle'),

                Tables\Columns\TextColumn::make('vehicle_type')
                    ->label('Type'),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'available',
                        'warning' => 'busy',
                        'danger' => 'inactive',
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
            'index' => Pages\ListTowingDrivers::route('/'),
            'create' => Pages\CreateTowingDriver::route('/create'),
            'edit' => Pages\EditTowingDriver::route('/{record}/edit'),
        ];
    }
}
