<?php

use Illuminate\Support\Facades\Route;

use App\Models\Customers;
use App\Models\Products;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/order', fn () => view('order', [
    'customers' => Customers::orderBy('name')->get(['id', 'name', 'email']),
    'products'  => Products::orderBy('name')->get(),
]))->name('Order.index');

Route::get('/orderReport', function () {
    return view('OrderReport');
})->name('OrderReport.index');