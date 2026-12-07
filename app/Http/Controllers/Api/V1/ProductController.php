<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        return Product::query()
            ->orderBy('name')
            ->paginate($validated['per_page'] ?? 15);
    }

    public function show(Product $product): Product
    {
        return $product;
    }
}
