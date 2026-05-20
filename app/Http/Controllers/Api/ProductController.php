<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private array $products = [
        [
            'id' => 1,
            'name' => 'Laptop',
            'price' => 12000000,
            'category' => 'Electronics',
            'stock' => 10
        ],
        [
            'id' => 2,
            'name' => 'Keyboard',
            'price' => 350000,
            'category' => 'Electronics',
            'stock' => 15,
        ],
        [
            'id' => 3,
            'name' => 'Mouse',
            'price' => 250000,
            'category' => 'Electronics',
            'stock' => 20,
        ],
    ];

    public function index()
    {
        $products = $this->products;
        return response()->json($products);
    }

    public function show(int $id)
    {
        foreach ($this->products as $product) {
            if ($product['id'] === $id) {
                return response()->json($product);
            }
        }

        return response()->json(['message' => 'Product not found'], 404);
    }

    public function showMaxPrice()
    {
        $prices = array_column($this->products, 'price');
        if (empty($prices)) {
            return response()->json(['message' => 'No products'], 404);
        }

        $maxPrice = max($prices);

        $maxProducts = array_values(array_filter($this->products, function ($p) use ($maxPrice) {
            return $p['price'] === $maxPrice;
        }));

        return response()->json([
            'max_price' => $maxPrice,
            'products' => $maxProducts,
        ]);
    }

    public function showMinStock()
    {
        $stocks = array_column($this->products, 'stock');
        if (empty($stocks)) {
            return response()->json(['message' => 'No products'], 404);
        }

        $minStock = min($stocks);

        $minProducts = array_values(array_filter($this->products, function ($p) use ($minStock) {
            return $p['stock'] === $minStock;
        }));

        return response()->json([
            'min_stock' => $minStock,
            'products' => $minProducts,
        ]);
    }

    public function filterByStock(Request $request)
    {
        $stock = $request->stock;

        $filteredProducts = array_filter($this->products, function ($product) use ($stock) {
            return $product['stock'] >= $stock;
        });

        return response()->json(array_values($filteredProducts));
    }

    public function filterByCategoryAndMinPrice(Request $request)
    {
        $category = $request->category;
        $minPrice = $request->min_price;

        $filteredProducts = array_filter(
            $this->products,
            function ($product) use ($category, $minPrice) {
                return stripos($product['category'], $category) !== false && $product['price'] >= $minPrice;
            }
        );

        return response()->json(array_values($filteredProducts));
    }

    public function search(Request $request)
    {
        $name = $request->name;

        $filteredProducts = array_filter($this->products, function ($product) use ($name) {
            return stripos($product['name'], $name) !== false;
        });

        return response()->json(array_values($filteredProducts));
    }
}
