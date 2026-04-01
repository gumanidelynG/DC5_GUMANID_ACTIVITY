<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Inventory;
use App\Models\Product;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with('product.supplier')->get();
        return Inertia::render('Inventories/Index', ['inventories' => $inventories]);
    }

    public function create()
    {
        $products = Product::where('is_active', true)->get();
        return Inertia::render('Inventories/Create', ['products' => $products]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id|unique:inventories,product_id',
            'quantity_on_hand' => 'required|integer|min:0',
            'quantity_reserved' => 'integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
            'last_stock_update' => 'required|date',
            'unit_cost' => 'required|numeric|min:0',
        ]);

        Inventory::create($validated);

        return redirect()->route('inventories.index')->with('success', 'Inventory record created successfully.');
    }

    public function show(Inventory $inventory)
    {
        $inventory->load('product.supplier');
        return Inertia::render('Inventories/Show', ['inventory' => $inventory]);
    }

    public function edit(Inventory $inventory)
    {
        $products = Product::where('is_active', true)->get();
        return Inertia::render('Inventories/Edit', [
            'inventory' => $inventory,
            'products' => $products
        ]);
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id|unique:inventories,product_id,' . $inventory->id,
            'quantity_on_hand' => 'required|integer|min:0',
            'quantity_reserved' => 'integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
            'last_stock_update' => 'required|date',
            'unit_cost' => 'required|numeric|min:0',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventories.index')->with('success', 'Inventory updated successfully.');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventories.index')->with('success', 'Inventory deleted successfully.');
    }
}
