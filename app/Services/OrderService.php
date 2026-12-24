<?php


namespace App\Services;

use App\Models\Customers;
use App\Models\Orders;
use App\Models\Products;
use App\Jobs\SendOrderConfirmation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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

           $customer = Customers::findOrFail($data['customers_id']);

            $order = $customer->orders()->create();

            foreach ($quantities as $id => $quantity) {
                $order->items()->create(['product_id' => $id, 'quantity' => $quantity]);
                $products[$id]->decrement('stock_on_hand', $quantity);
            }

            $order->recalculateTotals();
            
           $grandTotal = round((float) $order->grand_total);

            if (round((float) $data['paid_amount'], 2) < $grandTotal) {
                throw ValidationException::withMessages([
                    'paid_amount' => "Paid amount is less than the rounded total of {$grandTotal}.",
                ]);
            }

            $order->paid_amount = $grandTotal;
            $order->save();

            return $order;
        }, 3);

       $order->load('customer', 'items.product');

     try {
            SendOrderConfirmation::dispatch($order);

            Log::info('Order confirmation job dispatched', [
                'order_id' => $order->id,
            ]);
        } catch (Throwable $e) {
            Log::error('Order job dispatch failed: ' . $e->getMessage());
        }

        return $order;

      
    }
}