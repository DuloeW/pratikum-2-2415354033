<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{

    final array $transactions = [
        [
            "invoice" => "INV001",
            "customer" => "Andi",
            "total" => 500000
        ],
        [
            "invoice" => "INV002",
            "customer" => "Sinta",
            "total" => 300000
        ],
        [
            "invoice" => "INV003",
            "customer" => "Uyab",
            "total" => 500000
        ]
    ];

    public function index()
    {
        $transactions = $this->transactions;
        return response()->json($transactions);
    }

    public function summary()
    {
        $totalTransactions = count($this->transactions);
        $totalAmount = array_sum(array_column($this->transactions, 'total'));
        $averageAmount = $totalTransactions > 0 ? $totalAmount / $totalTransactions : 0;

        return response()->json([
            'total_transactions' => $totalTransactions,
            'total_amount' => $totalAmount,
            'average_amount' => $averageAmount
        ]);
    }

    public function showByCustomer(Request $request)
    {
        $name = $request->name;
        $transactions = collect($this->transactions)->filter(function ($t) use ($name) {
            return stripos($t['customer'], $name) !== false;
        })->values();

        return response()->json($transactions);
    }
}

