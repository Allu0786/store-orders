<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function lowStock(Request $request)
    {
        $request->validate(['threshold' => 'nullable|integer|min:0']);
        $threshold = (int) $request->input('threshold', config('shop.low_stock_threshold'));

        return response()->json([
            'data' => Products::where('stock_on_hand', '<', $threshold)
                ->orderBy('stock_on_hand')
                ->get(['id', 'name', 'code', 'stock_on_hand']),
        ]);
    }
}