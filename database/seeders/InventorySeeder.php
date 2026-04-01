<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventory;
use App\Models\Product;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::pluck('id')->toArray();

        $inventories = [
            [
                'product_id' => $products[0],
                'quantity_on_hand' => 25,
                'quantity_reserved' => 3,
                'reorder_level' => 10,
                'location' => 'Warehouse A - Section 1',
                'last_stock_update' => '2024-01-15',
                'unit_cost' => 950.00,
            ],
            [
                'product_id' => $products[1],
                'quantity_on_hand' => 150,
                'quantity_reserved' => 10,
                'reorder_level' => 50,
                'location' => 'Warehouse A - Section 2',
                'last_stock_update' => '2024-01-20',
                'unit_cost' => 18.50,
            ],
            [
                'product_id' => $products[2],
                'quantity_on_hand' => 75,
                'quantity_reserved' => 5,
                'reorder_level' => 25,
                'location' => 'Warehouse B - Section 1',
                'last_stock_update' => '2024-01-18',
                'unit_cost' => 32.00,
            ],
            [
                'product_id' => $products[3],
                'quantity_on_hand' => 40,
                'quantity_reserved' => 8,
                'reorder_level' => 15,
                'location' => 'Warehouse B - Section 2',
                'last_stock_update' => '2024-01-22',
                'unit_cost' => 65.00,
            ],
            [
                'product_id' => $products[4],
                'quantity_on_hand' => 20,
                'quantity_reserved' => 2,
                'reorder_level' => 8,
                'location' => 'Warehouse C - Section 1',
                'last_stock_update' => '2024-01-25',
                'unit_cost' => 280.00,
            ],
            [
                'product_id' => $products[5],
                'quantity_on_hand' => 60,
                'quantity_reserved' => 4,
                'reorder_level' => 20,
                'location' => 'Warehouse C - Section 2',
                'last_stock_update' => '2024-01-19',
                'unit_cost' => 45.00,
            ],
            [
                'product_id' => $products[6],
                'quantity_on_hand' => 35,
                'quantity_reserved' => 6,
                'reorder_level' => 12,
                'location' => 'Warehouse A - Section 3',
                'last_stock_update' => '2024-01-21',
                'unit_cost' => 110.00,
            ],
            [
                'product_id' => $products[7],
                'quantity_on_hand' => 90,
                'quantity_reserved' => 7,
                'reorder_level' => 30,
                'location' => 'Warehouse B - Section 3',
                'last_stock_update' => '2024-01-23',
                'unit_cost' => 25.00,
            ],
            [
                'product_id' => $products[8],
                'quantity_on_hand' => 30,
                'quantity_reserved' => 3,
                'reorder_level' => 10,
                'location' => 'Warehouse C - Section 3',
                'last_stock_update' => '2024-01-24',
                'unit_cost' => 150.00,
            ],
            [
                'product_id' => $products[9],
                'quantity_on_hand' => 15,
                'quantity_reserved' => 2,
                'reorder_level' => 5,
                'location' => 'Warehouse A - Section 4',
                'last_stock_update' => '2024-01-26',
                'unit_cost' => 275.00,
            ],
        ];

        foreach ($inventories as $inventory) {
            Inventory::create($inventory);
        }
    }
}
