<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class SalesInvoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'car_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'invoice_date',
        'due_date',
        'vehicle_price',
        'discount',
        'total',
        'payment_method',
        'status',
        'notes',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'vehicle_price' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (SalesInvoice $invoice) {
            if (empty($invoice->invoice_number)) {
                do {
                    $invoiceNumber =
                        'INV-' .
                        now()->format('Ymd') .
                        '-' .
                        strtoupper(Str::random(6));
                } while (
                    static::where('invoice_number', $invoiceNumber)->exists()
                );

                $invoice->invoice_number = $invoiceNumber;
            }

            if (empty($invoice->invoice_date)) {
                $invoice->invoice_date = now()->toDateString();
            }
        });

        static::saving(function (SalesInvoice $invoice) {
            $vehiclePrice = (float) ($invoice->vehicle_price ?? 0);
            $discount = (float) ($invoice->discount ?? 0);

            $invoice->total = max(
                0,
                $vehiclePrice - $discount
            );
        });
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}