<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\BillingResource\Pages;
use App\Models\Billing;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BillingResource extends Resource
{
    protected static ?string $model = Billing::class;


    protected static ?string $navigationIcon = 'heroicon-o-document-text';


    protected static ?string $navigationLabel = 'Invoices';


    protected static ?string $modelLabel = 'Invoice';


    protected static ?string $pluralModelLabel = 'Invoices';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([


                Forms\Components\Section::make('Invoice Information')
                    ->schema([


                        Forms\Components\TextInput::make('billing_number')
                            ->label('Invoice Number')
                            ->default(fn () => 'INV-' . now()->format('YmdHis'))
                            ->disabled()
                            ->dehydrated(),



                        Forms\Components\Select::make('type')
                            ->label('Transaction Type')
                            ->options([

                                'car_sale' => 'Car Sale',

                                'service' => 'Service',

                            ])
                            ->required(),



                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([

                                'draft' => 'Draft',

                                'unpaid' => 'Unpaid',

                                'paid' => 'Paid',

                                'cancelled' => 'Cancelled',

                            ])
                            ->default('draft')
                            ->required(),



                        Forms\Components\DatePicker::make('billing_date')
                            ->label('Invoice Date')
                            ->default(now())
                            ->required(),



                        Forms\Components\DatePicker::make('due_date')
                            ->label('Due Date'),

                    ])
                    ->columns(2),




                Forms\Components\Section::make('Customer Information')
                    ->schema([


                        Forms\Components\TextInput::make('customer_name')
                            ->label('Customer Name')
                            ->required(),



                        Forms\Components\TextInput::make('customer_email')
                            ->label('Email')
                            ->email(),



                        Forms\Components\TextInput::make('customer_phone')
                            ->label('Phone'),

                    ])
                    ->columns(3),




                Forms\Components\Section::make('Invoice Items')
                    ->schema([


                        Forms\Components\Repeater::make('items')
                            ->relationship()
                            ->schema([


                                Forms\Components\TextInput::make('description')
                                    ->label('Description')
                                    ->required(),



                                Forms\Components\TextInput::make('qty')
                                    ->label('Qty')
                                    ->numeric()
                                    ->default(1)
                                    ->live()
                                    ->afterStateUpdated(function (
                                        Get $get,
                                        Set $set
                                    ) {

                                        $qty = (float) $get('qty');

                                        $price = (float) $get('price');


                                        $set(
                                            'subtotal',
                                            $qty * $price
                                        );

                                    }),




                                Forms\Components\TextInput::make('price')
                                    ->label('Price')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->live()
                                    ->afterStateUpdated(function (
                                        Get $get,
                                        Set $set
                                    ) {


                                        $qty = (float) $get('qty');

                                        $price = (float) $get('price');


                                        $set(
                                            'subtotal',
                                            $qty * $price
                                        );


                                    }),




                                Forms\Components\TextInput::make('subtotal')
                                    ->label('Subtotal')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled()
                                    ->dehydrated(),


                            ])
                            ->columns(4)
                            ->defaultItems(1)
                            ->addActionLabel('Add Item'),


                    ]),





                Forms\Components\Section::make('Payment Summary')
                    ->schema([


                        Forms\Components\TextInput::make('subtotal')
                            ->label('Subtotal')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),



                        Forms\Components\TextInput::make('discount')
                            ->label('Discount')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),



                        Forms\Components\TextInput::make('tax')
                            ->label('Tax')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),



                        Forms\Components\TextInput::make('grand_total')
                            ->label('Grand Total')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),


                    ])
                    ->columns(4),




                Forms\Components\Textarea::make('notes')
                    ->label('Notes')
                    ->columnSpanFull(),



            ]);
    }





    public static function table(Table $table): Table
    {
        return $table
            ->columns([


                Tables\Columns\TextColumn::make('billing_number')
                    ->label('Invoice')
                    ->searchable()
                    ->sortable(),



                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Customer')
                    ->searchable(),



                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge(),



                Tables\Columns\TextColumn::make('status')
                    ->badge(),



                Tables\Columns\TextColumn::make('grand_total')
                    ->label('Total')
                    ->money('IDR'),



                Tables\Columns\TextColumn::make('billing_date')
                    ->date(),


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

            'index' => Pages\ListBillings::route('/'),

            'create' => Pages\CreateBilling::route('/create'),

            'edit' => Pages\EditBilling::route('/{record}/edit'),

        ];
    }
}