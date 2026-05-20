<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    final array $customers = [
        [
            'id' => 1,
            'name' => 'Andi',
            'city' => 'Denpasar'
        ],
        [
            'id' => 2,
            'name' => 'Sinta',
            'city' => 'Bandung'
        ],
        [
            'id' => 3,
            'name' => 'Budi',
            'city' => 'Denpasar'
        ],
        [
            'id' => 4,
            'name' => 'Dewi',
            'city' => 'Jakarta'
        ],
    ];

    public function index()
    {
        $customers = $this->customers;
        return response()->json($customers);
    }

    public function showByCity(string $city)
    {
        $customers = collect($this->customers)->where('city', $city)->values();
        return response()->json($customers);
    }

    public function search(Request $request)
    {
        $name = $request->name;
        if ($name === '') {
            return response()->json(array_values($this->customers));
        }

        $customers = collect($this->customers)->filter(function ($c) use ($name) {
            return stripos($c['name'], $name) !== false;
        })->values();

        return response()->json($customers);
    }
}
