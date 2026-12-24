<?php

namespace App\Http\Controllers;
use App\Models\Customers;
use Illuminate\Http\Request;
use App\Models\Orders;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, OrderService $service): JsonResponse
    {
        $order = $service->create($request->validated());

        return response()->json(['data' => $order], 201);
    }
    
    
    public function history(Request $request): JsonResponse
    {
    $data = $request->validate(['email' => ['nullable', 'email']]);
    $query = Orders::with('customer', 'items.product')->latest();

    if (! empty($data['email'])) {
        $customer = Customers::where('email', $data['email'])->first();

        if (! $customer) {
            return response()->json(['message' => 'No customer found with this email.'], 404);
        }

        $query->where('customers_id', $customer->id);
    }

    return response()->json(['data' => ['orders' => $query->get()]]);
    }


}