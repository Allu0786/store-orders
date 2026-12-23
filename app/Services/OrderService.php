<?php

namespace App\Services;

use App\Mail\OrderConfirmation;
use App\Models\Customers;
use App\Models\Orders;
use App\Models\Products;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Throwable;

class OrderService
{
    public function create(array $data): Orders
    {
        $order = DB::transaction(function () use ($data) {
            // Merge repeated lines for the same product
            $quantities = collect($data['items'])
                ->groupBy('product_id')
                ->map(fn ($lines) => (int) $lines->sum('quantity'));

            // Lock the rows so two orders cannot take the same stock
            $products = Products::whereIn('id', $quantities->keys())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $errors = [];
            foreach ($quantities as $id => $quantity) {
                $product = $products[$id];
                if ($product->stock_on_hand < $quantity) {
                    $errors[] = "{$product->name}: only {$product->stock_on_hand} in stock, {$quantity} requested.";
                }
            }

            if ($errors) {
                throw ValidationException::withMessages(['items' => $errors]);
            }

           $customer = Customers::findOrFail($data['customer_id']);

            $order = $customer->orders()->create();

            foreach ($quantities as $id => $quantity) {
                $order->items()->create(['product_id' => $id, 'quantity' => $quantity]);
                $products[$id]->decrement('stock_on_hand', $quantity);
            }

            $order->recalculateTotals();
            
            if (round((float) $data['paid_amount'], 2) < round((float) $order->grand_total, 2)) {
                 throw ValidationException::withMessages([
                        'paid_amount' => "Paid amount is less than the total of {$order->grand_total}.",
                    ]);
                }

                
            $order->paid_amount = $data['paid_amount'];
            $order->save();

            return $order;
        }, 3);

       $order->load('customer', 'items.product');

        // Send email only if customer relationship exists
        try {
            if ($order->customer && $order->customer->email) {
                Mail::to($order->customer->email)
                    ->send(new OrderConfirmation($order));
            }
        } catch (Throwable $e) {
            report($e);
        }

        return $order;

      
    }
}