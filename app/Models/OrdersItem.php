<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdersItem extends Model
{
    protected $fillable = ['product_id', 'quantity'];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'tax_percentage' => 'decimal:2',
        'line_subtotal' => 'decimal:2',
        'line_tax' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saving(function (OrdersItem $item) {
            if (! $item->exists || $item->isDirty('product_id')) {
                $item->load('product');
                $item->unit_price = $item->product->price;
                $item->tax_percentage = $item->product->tax_percentage;
            }

            $item->line_subtotal = round($item->unit_price * $item->quantity, 2);
            $item->line_tax = round($item->line_subtotal * $item->tax_percentage / 100, 2);
            $item->line_total = round($item->line_subtotal + $item->line_tax, 2);
        });
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Orders::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Products::class);
    }
}