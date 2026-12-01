<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\NegotiationResource\Pages;
use App\Models\Negotiation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;

class NegotiationResource extends Resource
{
    protected static ?string $model = Negotiation::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Negosiasi Harga';

    protected static ?string $navigationGroup = 'Customer Requests';

    protected static ?string $modelLabel = 'Negosiasi Harga';

    protected static ?string $pluralModelLabel = 'Negosiasi Harga';

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Informasi Penawaran')
                ->schema([

                    Forms\Components\TextInput::make('id')
                        ->label('Kode Negosiasi')
                        ->formatStateUsing(
                            fn ($state, $record) =>
                                $record
                                    ? 'NEG-' . str_pad($record->id, 5, '0', STR_PAD_LEFT)
                                    : null
                        )
                        ->disabled()
                        ->dehydrated(false),

                    Forms\Components\Select::make('car_id')
                        ->label('Kendaraan')
                        ->relationship('car', 'name')
                        ->searchable()
                        ->preload()
                        ->disabled(),

                    Forms\Components\TextInput::make('customer_name')
                        ->label('Nama Lengkap')
                        ->formatStateUsing(
                            fn ($state, $record) =>
                                $record?->user?->name
                        )
                        ->disabled()
                        ->dehydrated(false),

                    Forms\Components\TextInput::make('phone')
                        ->label('Nomor WhatsApp')
                        ->formatStateUsing(
                            fn ($state, $record) =>
                                $record?->user?->phone
                        )
                        ->disabled()
                        ->dehydrated(false),

                    Forms\Components\TextInput::make('offer_price')
                        ->label('Harga Penawaran Customer')
                        ->numeric()
                        ->prefix('Rp')
                        ->disabled(),

                    /*
                    |--------------------------------------------------------------------------
                    | HARGA PENAWARAN BALIK
                    |--------------------------------------------------------------------------
                    */

                    Forms\Components\TextInput::make('counter_price')
                        ->label('Harga Penawaran Balik')
                        ->numeric()
                        ->prefix('Rp')
                        ->minValue(0)
                        ->nullable()
                        ->helperText(
                            'Isi harga yang ingin ditawarkan kembali kepada customer.'
                        ),

                    Forms\Components\Select::make('status')
                        ->label('Status Negosiasi')
                        ->options([
                            'pending' => 'Menunggu',
                            'accepted' => 'Disetujui',
                            'rejected' => 'Ditolak',
                        ])
                        ->disabled()
                        ->dehydrated(false),

                    Forms\Components\Textarea::make('message')
                        ->label('Pesan dari Customer')
                        ->rows(5)
                        ->disabled()
                        ->dehydrated(false),

                    Forms\Components\Textarea::make('feedback')
                        ->label('Catatan Admin')
                        ->rows(4)
                        ->placeholder(
                            'Catatan admin terkait negosiasi...'
                        )
                        ->nullable(),

                ])
                ->columns(2),
        ]);
    }

    public static function table(
        \Filament\Tables\Table $table
    ): \Filament\Tables\Table {
        return $table
            ->columns([

                \Filament\Tables\Columns\TextColumn::make('id')
                    ->label('Kode')
                    ->formatStateUsing(
                        fn ($state) =>
                            'NEG-' . str_pad($state, 5, '0', STR_PAD_LEFT)
                    )
                    ->searchable(),

                \Filament\Tables\Columns\TextColumn::make('user.name')
                    ->label('Customer')
                    ->searchable(),

                \Filament\Tables\Columns\TextColumn::make('car.name')
                    ->label('Kendaraan')
                    ->searchable(),

                \Filament\Tables\Columns\TextColumn::make('offer_price')
                    ->label('Penawaran')
                    ->money('IDR')
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make(
                    'counter_price'
                )
                    ->label('Penawaran Balik')
                    ->money('IDR')
                    ->placeholder('-'),

                \Filament\Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'accepted',
                        'danger' => 'rejected',
                    ])
                    ->formatStateUsing(
                        fn (string $state): string => match ($state) {
                            'pending' => 'Menunggu',
                            'accepted' => 'Disetujui',
                            'rejected' => 'Ditolak',
                            default => ucfirst($state),
                        }
                    ),

                \Filament\Tables\Columns\TextColumn::make(
                    'created_at'
                )
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

            ])
            ->actions([
                \Filament\Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                \Filament\Tables\Actions\BulkActionGroup::make([
                    \Filament\Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNegotiations::route('/'),
            'create' => Pages\CreateNegotiation::route('/create'),
            'edit' => Pages\EditNegotiation::route('/{record}/edit'),
        ];
    }
}