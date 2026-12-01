<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SalesInvoiceResource\Pages;
use App\Models\Car;
use App\Models\SalesInvoice;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Forms\Get;
use Filament\Forms\Set;

class SalesInvoiceResource extends Resource
{
    protected static ?string $model = SalesInvoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Sales Management';

    protected static ?string $navigationLabel = 'Invoice Penjualan';

    protected static ?string $modelLabel = 'Invoice Penjualan';

    protected static ?string $pluralModelLabel = 'Invoice Penjualan';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Invoice')
                    ->description('Data utama invoice transaksi kendaraan.')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('invoice_number')
                                    ->label('Nomor Invoice')
                                    ->placeholder('Otomatis dibuat sistem')
                                    ->disabled()
                                    ->dehydrated(false),

                                DatePicker::make('invoice_date')
                                    ->label('Tanggal Invoice')
                                    ->default(now())
                                    ->required()
                                    ->native(false),

                                DatePicker::make('due_date')
                                    ->label('Jatuh Tempo')
                                    ->native(false)
                                    ->afterOrEqual('invoice_date'),
                            ]),
                    ]),

                Section::make('Kendaraan')
                    ->description('Pilih kendaraan yang menjadi objek transaksi.')
                    ->icon('heroicon-o-truck')
                    ->schema([
                        Select::make('car_id')
                            ->label('Kendaraan')
                            ->relationship(
                                name: 'car',
                                titleAttribute: 'name'
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(function (
                                $state,
                                Set $set,
                                Get $get
                            ) {
                                if (!$state) {
                                    $set('vehicle_price', 0);
                                    $set(
                                        'total',
                                        0
                                    );

                                    return;
                                }

                                $car = Car::find($state);

                                $price = (float) ($car?->price ?? 0);

                                $set(
                                    'vehicle_price',
                                    $price
                                );

                                $discount = (float) (
                                    $get('discount') ?? 0
                                );

                                $set(
                                    'total',
                                    max(
                                        0,
                                        $price - $discount
                                    )
                                );
                            }),
                    ]),

                Section::make('Data Customer')
                    ->description('Informasi pelanggan yang menerima invoice.')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('customer_name')
                                    ->label('Nama Lengkap')
                                    ->placeholder('Masukkan nama customer')
                                    ->required()
                                    ->maxLength(255),

                                TextInput::make('customer_phone')
                                    ->label('Nomor HP')
                                    ->placeholder('Contoh: 081234567890')
                                    ->tel()
                                    ->maxLength(30),

                                TextInput::make('customer_email')
                                    ->label('Email')
                                    ->placeholder('customer@email.com')
                                    ->email()
                                    ->maxLength(255),
                            ]),
                    ]),

                Section::make('Detail Transaksi')
                    ->description('Harga kendaraan dan potongan harga.')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('vehicle_price')
                                    ->label('Harga Kendaraan')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required()
                                    ->minValue(0)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (
                                        $state,
                                        Set $set,
                                        Get $get
                                    ) {
                                        $price = (float) (
                                            $state ?? 0
                                        );

                                        $discount = (float) (
                                            $get('discount') ?? 0
                                        );

                                        $set(
                                            'total',
                                            max(
                                                0,
                                                $price - $discount
                                            )
                                        );
                                    }),

                                TextInput::make('discount')
                                    ->label('Diskon')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->default(0)
                                    ->minValue(0)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (
                                        $state,
                                        Set $set,
                                        Get $get
                                    ) {
                                        $price = (float) (
                                            $get('vehicle_price') ?? 0
                                        );

                                        $discount = (float) (
                                            $state ?? 0
                                        );

                                        $set(
                                            'total',
                                            max(
                                                0,
                                                $price - $discount
                                            )
                                        );
                                    }),

                                TextInput::make('total')
                                    ->label('Total Pembayaran')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->readOnly()
                                    ->dehydrated(false)
                                    ->helperText(
                                        'Total = Harga kendaraan - Diskon'
                                    ),
                            ]),
                    ]),

                Section::make('Pembayaran')
                    ->description('Metode pembayaran dan status transaksi.')
                    ->icon('heroicon-o-credit-card')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('payment_method')
                                    ->label('Metode Pembayaran')
                                    ->options([
                                        'cash' => 'Cash',
                                        'bank_transfer' => 'Bank Transfer',
                                        'leasing' => 'Leasing',
                                        'credit_financing' => 'Credit Financing',
                                    ])
                                    ->default('cash')
                                    ->required()
                                    ->native(false),

                                Select::make('status')
                                    ->label('Status Invoice')
                                    ->options([
                                        'draft' => 'Draft',
                                        'negotiation_approved' => 'Negotiation Approved',
                                        'invoice_issued' => 'Invoice Issued',
                                        'waiting_payment' => 'Waiting Payment',
                                        'dp_paid' => 'DP Paid',
                                        'fully_paid' => 'Fully Paid',
                                        'completed' => 'Completed',
                                        'cancelled' => 'Cancelled',
                                    ])
                                    ->default('draft')
                                    ->required()
                                    ->native(false),
                            ]),
                    ]),

                Section::make('Catatan')
                    ->schema([
                        Textarea::make('notes')
                            ->label('Catatan Invoice')
                            ->placeholder(
                                'Tambahkan catatan transaksi jika diperlukan...'
                            )
                            ->rows(4)
                            ->maxLength(2000),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort(
                'created_at',
                'desc'
            )
            ->columns([
                TextColumn::make('invoice_number')
                    ->label('No. Invoice')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('car.name')
                    ->label('Kendaraan')
                    ->searchable()
                    ->sortable()
                    ->description(
                        fn (SalesInvoice $record): string =>
                            $record->car?->brand?->name
                                ?? ''
                    ),

                TextColumn::make('customer_name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('customer_phone')
                    ->label('No. HP')
                    ->searchable(),

                TextColumn::make('vehicle_price')
                    ->label('Harga')
                    ->money(
                        'IDR',
                        locale: 'id'
                    )
                    ->sortable(),

                TextColumn::make('discount')
                    ->label('Diskon')
                    ->money(
                        'IDR',
                        locale: 'id'
                    )
                    ->sortable(),

                TextColumn::make('total')
                    ->label('Total')
                    ->money(
                        'IDR',
                        locale: 'id'
                    )
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('payment_method')
                    ->label('Pembayaran')
                    ->formatStateUsing(
                        fn (string $state): string => match ($state) {
                            'cash' => 'Cash',
                            'bank_transfer' => 'Bank Transfer',
                            'leasing' => 'Leasing',
                            'credit_financing' => 'Credit Financing',
                            default => ucfirst(
                                str_replace(
                                    '_',
                                    ' ',
                                    $state
                                )
                            ),
                        }
                    )
                    ->badge(),

                TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(
                        fn (string $state): string => match ($state) {
                            'draft' => 'Draft',
                            'negotiation_approved' => 'Negotiation Approved',
                            'invoice_issued' => 'Invoice Issued',
                            'waiting_payment' => 'Waiting Payment',
                            'dp_paid' => 'DP Paid',
                            'fully_paid' => 'Fully Paid',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',
                            default => ucfirst(
                                str_replace(
                                    '_',
                                    ' ',
                                    $state
                                )
                            ),
                        }
                    )
                    ->badge()
                    ->color(
                        fn (string $state): string => match ($state) {
                            'draft' => 'gray',
                            'negotiation_approved' => 'warning',
                            'invoice_issued' => 'info',
                            'waiting_payment' => 'warning',
                            'dp_paid' => 'info',
                            'fully_paid' => 'success',
                            'completed' => 'success',
                            'cancelled' => 'danger',
                            default => 'gray',
                        }
                    ),

                TextColumn::make('invoice_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'negotiation_approved' => 'Negotiation Approved',
                        'invoice_issued' => 'Invoice Issued',
                        'waiting_payment' => 'Waiting Payment',
                        'dp_paid' => 'DP Paid',
                        'fully_paid' => 'Fully Paid',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),

                SelectFilter::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'cash' => 'Cash',
                        'bank_transfer' => 'Bank Transfer',
                        'leasing' => 'Leasing',
                        'credit_financing' => 'Credit Financing',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListSalesInvoices::route('/'),
            'create' => Pages\CreateSalesInvoice::route('/create'),
            'edit' => Pages\EditSalesInvoice::route('/{record}/edit'),
        ];
    }
}