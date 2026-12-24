<?php

namespace Tests\Feature;

use App\Jobs\SendOrderConfirmation;
use App\Models\Customers;
use App\Models\Products;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class OrderStockTest extends TestCase
{
    use RefreshDatabase;

    // Safety check: stop before anything can wipe your real database
   protected function beforeRefreshingDatabase()
    {
        if (
            config('database.default') !== 'mysql' ||
            config('database.connections.mysql.database') !== 'store_orders_db'
        ) {
            $this->fail('Tests must use the dedicated MySQL testing database.');
        }
    }

    private function placeOrder(int $quantity): array
    {
        Queue::fake();

        $customer = Customers::forceCreate([
            'name' => 'Test Customer',
            'email' => 'test@example.com',
        ]);

        $product = Products::forceCreate([
            'name' => 'Test Product',
            'code' => 'TEST-001',
            'price' => 100,
            'tax_percentage' => 18,
            'stock_on_hand' => 5,
        ]);

        $response = $this->postJson('/api/orders', [
            'customers_id' => $customer->id,
            'items' => [['product_id' => $product->id, 'quantity' => $quantity]],
            'paid_amount' => 1000,
        ]);

        return [$response, $product];
    }

    public function test_quantity_above_stock_is_rejected(): void
    {
        [$response, $product] = $this->placeOrder(6);

        $response->assertStatus(422)->assertJsonValidationErrors('items');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('orders_items', 0);
        $this->assertSame(5, (int) $product->fresh()->stock_on_hand);
        Queue::assertNothingPushed();
    }

    public function test_quantity_equal_to_stock_is_accepted(): void
    {
        [$response, $product] = $this->placeOrder(5);

        $response->assertSuccessful();

        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(0, (int) $product->fresh()->stock_on_hand);
        Queue::assertPushed(SendOrderConfirmation::class);
    }

}