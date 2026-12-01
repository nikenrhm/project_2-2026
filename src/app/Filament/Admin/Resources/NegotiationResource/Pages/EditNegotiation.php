<?php

namespace App\Filament\Admin\Resources\NegotiationResource\Pages;

use App\Filament\Admin\Resources\NegotiationResource;
use App\Filament\Admin\Resources\SalesInvoiceResource;
use App\Models\SalesInvoice;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditNegotiation extends EditRecord
{
    protected static string $resource = NegotiationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            /*
            |--------------------------------------------------------------------------
            | ACC NEGOSIASI DAN BUAT INVOICE
            |--------------------------------------------------------------------------
            */
            Actions\Action::make('approve')
                ->label('ACC & Buat Invoice')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(
                    fn (): bool =>
                        $this->record->status === 'pending'
                        && ! $this->record->salesInvoice()->exists()
                )
                ->modalHeading('ACC Negosiasi')
                ->modalDescription(
                    'Setujui harga kesepakatan dan buat invoice penjualan secara otomatis.'
                )
                ->modalSubmitActionLabel('ACC & Buat Invoice')
                ->form([
                    Forms\Components\TextInput::make('counter_price')
                        ->label('Harga Kesepakatan')
                        ->numeric()
                        ->prefix('Rp')
                        ->minValue(0)
                        ->required()
                        ->default(
                            fn () =>
                                $this->record->counter_price
                                ?? $this->record->offer_price
                        ),

                    Forms\Components\Textarea::make('feedback')
                        ->label('Catatan Admin untuk Customer')
                        ->placeholder(
                            'Tuliskan informasi kesepakatan atau instruksi untuk customer...'
                        )
                        ->rows(4)
                        ->nullable(),
                ])
                ->action(function (array $data): void {
                    $invoice = DB::transaction(function () use ($data): SalesInvoice {
                        /*
                        |--------------------------------------------------------------------------
                        | AMBIL DAN KUNCI DATA NEGOSIASI
                        |--------------------------------------------------------------------------
                        */
                        $negotiation = $this->record
                            ->newQuery()
                            ->lockForUpdate()
                            ->findOrFail($this->record->getKey());

                        if ($negotiation->status !== 'pending') {
                            throw ValidationException::withMessages([
                                'counter_price' =>
                                    'Negosiasi ini sudah diproses sebelumnya.',
                            ]);
                        }

                        if (
                            SalesInvoice::query()
                                ->where(
                                    'negotiation_id',
                                    $negotiation->id
                                )
                                ->exists()
                        ) {
                            throw ValidationException::withMessages([
                                'counter_price' =>
                                    'Invoice untuk negosiasi ini sudah tersedia.',
                            ]);
                        }

                        if (
                            blank($negotiation->customer_name)
                            || blank($negotiation->phone)
                        ) {
                            throw ValidationException::withMessages([
                                'counter_price' =>
                                    'Nama customer dan nomor WhatsApp wajib tersedia sebelum membuat invoice.',
                            ]);
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | TENTUKAN HARGA KESEPAKATAN
                        |--------------------------------------------------------------------------
                        */
                        $finalPrice = (float) $data['counter_price'];

                        /*
                        |--------------------------------------------------------------------------
                        | UPDATE NEGOSIASI
                        |--------------------------------------------------------------------------
                        */
                        $negotiation->update([
                            'counter_price' => $finalPrice,
                            'status' => 'accepted',
                            'feedback' => $data['feedback'] ?? null,
                            'responded_at' => now(),
                        ]);

                        /*
                        |--------------------------------------------------------------------------
                        | BUAT INVOICE PENJUALAN
                        |--------------------------------------------------------------------------
                        */
                        return SalesInvoice::create([
                            'negotiation_id' => $negotiation->id,
                            'car_id' => $negotiation->car_id,

                            // Data customer berasal dari tabel negotiations.
                            'customer_name' => $negotiation->customer_name,
                            'customer_email' => null,
                            'customer_phone' => $negotiation->phone,

                            'invoice_date' => now(),
                            'vehicle_price' => $finalPrice,
                            'discount' => 0,
                            'total' => $finalPrice,
                            'payment_method' => 'cash',
                            'status' => 'negotiation_approved',
                            'notes' => $data['feedback'] ?? null,
                        ]);
                    });

                    /*
                    |--------------------------------------------------------------------------
                    | NOTIFIKASI BERHASIL
                    |--------------------------------------------------------------------------
                    */
                    Notification::make()
                        ->success()
                        ->title('Negosiasi berhasil disetujui')
                        ->body(
                            'Invoice '
                            . $invoice->invoice_number
                            . ' berhasil dibuat.'
                        )
                        ->send();

                    /*
                    |--------------------------------------------------------------------------
                    | ARAHKAN KE HALAMAN INVOICE
                    |--------------------------------------------------------------------------
                    */
                    $this->redirect(
                        SalesInvoiceResource::getUrl('edit', [
                            'record' => $invoice,
                        ])
                    );
                }),

            /*
            |--------------------------------------------------------------------------
            | TOLAK NEGOSIASI
            |--------------------------------------------------------------------------
            */
            Actions\Action::make('reject')
                ->label('Tolak')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(
                    fn (): bool =>
                        $this->record->status === 'pending'
                        && ! $this->record->salesInvoice()->exists()
                )
                ->requiresConfirmation()
                ->modalHeading('Tolak Negosiasi')
                ->modalDescription(
                    'Customer akan dapat melihat alasan penolakan ini jika halaman status negosiasi menampilkan feedback admin.'
                )
                ->modalSubmitActionLabel('Tolak Negosiasi')
                ->form([
                    Forms\Components\Textarea::make('feedback')
                        ->label('Alasan Penolakan')
                        ->placeholder(
                            'Tuliskan alasan penolakan untuk customer...'
                        )
                        ->required()
                        ->rows(4),
                ])
                ->action(function (array $data): void {
                    $this->record->update([
                        'status' => 'rejected',
                        'feedback' => $data['feedback'],
                        'responded_at' => now(),
                    ]);

                    Notification::make()
                        ->danger()
                        ->title('Negosiasi ditolak')
                        ->body(
                            'Status dan feedback penolakan berhasil disimpan.'
                        )
                        ->send();

                    $this->redirect(
                        NegotiationResource::getUrl('index')
                    );
                }),

            /*
            |--------------------------------------------------------------------------
            | BUKA INVOICE YANG SUDAH ADA
            |--------------------------------------------------------------------------
            */
            Actions\Action::make('openInvoice')
                ->label('Buka Invoice')
                ->icon('heroicon-o-document-text')
                ->color('primary')
                ->visible(
                    fn (): bool =>
                        $this->record->salesInvoice()->exists()
                )
                ->url(
                    fn (): string =>
                        SalesInvoiceResource::getUrl('edit', [
                            'record' => $this->record
                                ->salesInvoice()
                                ->firstOrFail(),
                        ])
                ),

            /*
            |--------------------------------------------------------------------------
            | HAPUS NEGOSIASI
            |--------------------------------------------------------------------------
            */
            Actions\DeleteAction::make()
                ->label('Hapus')
                ->requiresConfirmation()
                ->visible(
                    fn (): bool =>
                        ! $this->record->salesInvoice()->exists()
                ),
        ];
    }
}
