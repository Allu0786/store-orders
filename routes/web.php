<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/order', function () {
    return view('order');
})->name('order.index');

Route::get('/orderReport', function () {
    return view('orderReport');
})->name('orderReport.index');
