<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('supplier', 'inventory')
            ->where('is_active', true)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'description' => $product->description,
                    'price' => $product->price,
                    'category' => $product->category,
                    'brand' => $product->brand,
                    'supplier' => [
                        'id' => $product->supplier->id,
                        'name' => $product->supplier->name,
                    ],
                    'inventory' => $product->inventory ? [
                        'quantity_on_hand' => $product->inventory->quantity_on_hand,
                        'available_quantity' => $product->inventory->available_quantity,
                        'location' => $product->inventory->location,
                    ] : null,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $products,
            'message' => 'Products retrieved successfully'
        ]);
    }

    public function show(Product $product)
    {
        if (!$product->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found or inactive'
            ], 404);
        }

        $product->load('supplier', 'inventory');

        $productData = [
            'id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'description' => $product->description,
            'price' => $product->price,
            'category' => $product->category,
            'brand' => $product->brand,
            'supplier' => [
                'id' => $product->supplier->id,
                'name' => $product->supplier->name,
                'email' => $product->supplier->email,
                'phone' => $product->supplier->phone,
            ],
            'inventory' => $product->inventory ? [
                'quantity_on_hand' => $product->inventory->quantity_on_hand,
                'quantity_reserved' => $product->inventory->quantity_reserved,
                'available_quantity' => $product->inventory->available_quantity,
                'reorder_level' => $product->inventory->reorder_level,
                'location' => $product->inventory->location,
                'last_stock_update' => $product->inventory->last_stock_update,
                'unit_cost' => $product->inventory->unit_cost,
                'is_below_reorder_level' => $product->inventory->isBelowReorderLevel(),
            ] : null,
        ];

        return response()->json([
            'success' => true,
            'data' => $productData,
            'message' => 'Product retrieved successfully'
        ]);
    }

    public function store(Request $request)
    {
        return response()->json([
            'success' => false,
            'message' => 'Product creation not allowed through public API'
        ], 403);
    }

    public function update(Request $request, Product $product)
    {
        return response()->json([
            'success' => false,
            'message' => 'Product updates not allowed through public API'
        ], 403);
    }

    public function destroy(Product $product)
    {
        return response()->json([
            'success' => false,
            'message' => 'Product deletion not allowed through public API'
        ], 403);
    }
}
