<?php

use Illuminate\Support\Facades\Route;

use App\Models\Customers;
use App\Models\Products;


Route::get('/', function () {
     return redirect()->route('Order.index');
});

Route::get('/order', fn () => view('order', [
    'customers' => Customers::orderBy('name')->get(['id', 'name', 'email']),
    'products'  => Products::orderBy('name')->get(),
]))->name('Order.index');

Route::get('/orderReport', fn () => view('OrderReport', [
    'customers' => Customers::orderBy('email')->get(['id', 'email']),
]))->name('OrderReport.index');