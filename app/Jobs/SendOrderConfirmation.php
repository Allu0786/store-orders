<?php

namespace App\Jobs;

use App\Mail\OrderConfirmation;
use App\Models\Orders;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmation implements ShouldQueue
{
    use Queueable;

    public function __construct(public Orders $order) {}

    public function handle(): void
    {
    $this->order->load('customer', 'items.product');

    $email = $this->order->customer?->email;

    if (!$email) {
        throw new \Exception('Customer email not found.');
    }

    Log::info('Order confirmation email simulated successfully', [
        'order_id' => $this->order->id,
        'customer_email' => $email,
        'grand_total' => $this->order->grand_total,
    ]);
        }
}