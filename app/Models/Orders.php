<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Orders extends Model
{
    // Totals are not fillable, so request input cannot set them
    protected $fillable = ['customers_id','paid_amount'];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_total' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customers::class, 'customers_id');
    }

    public function items(): HasMany
    {
         return $this->hasMany(OrdersItem::class, 'order_id');
    }

    public function recalculateTotals(): void
    {
        $this->subtotal = $this->items()->sum('line_subtotal');
        $this->tax_total = $this->items()->sum('line_tax');
        $this->grand_total = round($this->subtotal + $this->tax_total, 2);
        $this->save();
    }
}