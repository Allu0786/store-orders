<?php

namespace App\Http\Controllers;

use App\Models\Customers;

class OrderReportController extends Controller
{
    public function index()
    {
        $customers = Customers::all();

        return view('OrderReport', compact('customers'));
    }
}

?>