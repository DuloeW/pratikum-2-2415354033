<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(TransactionController $transactionController, ProductController $productController, CustomerController $customerController)
    {
        $transaction = $transactionController->index()->getData(true);
        $products = $productController->index()->getData(true);
        $customers = $customerController->index()->getData(true);

        return view('dashboard', compact('products', 'transaction', 'customers'));
    }   
}
