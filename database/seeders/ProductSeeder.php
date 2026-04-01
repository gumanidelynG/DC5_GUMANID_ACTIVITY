<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Supplier;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = Supplier::pluck('id')->toArray();

        $products = [
            [
                'name' => 'Laptop Pro 15"',
                'sku' => 'LP-15-001',
                'description' => 'High-performance laptop with 15-inch display, 16GB RAM, 512GB SSD',
                'price' => 1299.99,
                'category' => 'Laptops',
                'brand' => 'TechBrand',
                'supplier_id' => $suppliers[0],
                'is_active' => true,
            ],
            [
                'name' => 'Wireless Mouse',
                'sku' => 'WM-001',
                'description' => 'Ergonomic wireless mouse with precision tracking',
                'price' => 29.99,
                'category' => 'Accessories',
                'brand' => 'Peripherals Co',
                'supplier_id' => $suppliers[1],
                'is_active' => true,
            ],
            [
                'name' => 'USB-C Hub',
                'sku' => 'UCH-001',
                'description' => '7-in-1 USB-C hub with HDMI, USB 3.0, SD card reader',
                'price' => 49.99,
                'category' => 'Accessories',
                'brand' => 'ConnectTech',
                'supplier_id' => $suppliers[2],
                'is_active' => true,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'sku' => 'MK-001',
                'description' => 'RGB mechanical keyboard with blue switches',
                'price' => 89.99,
                'category' => 'Keyboards',
                'brand' => 'KeyMaster',
                'supplier_id' => $suppliers[3],
                'is_active' => true,
            ],
            [
                'name' => '27" Monitor',
                'sku' => 'MON-27-001',
                'description' => '4K IPS monitor with HDR support',
                'price' => 399.99,
                'category' => 'Monitors',
                'brand' => 'DisplayTech',
                'supplier_id' => $suppliers[4],
                'is_active' => true,
            ],
            [
                'name' => 'Webcam HD',
                'sku' => 'WC-001',
                'description' => '1080p HD webcam with noise-canceling microphone',
                'price' => 69.99,
                'category' => 'Webcams',
                'brand' => 'VideoPro',
                'supplier_id' => $suppliers[0],
                'is_active' => true,
            ],
            [
                'name' => 'External SSD 1TB',
                'sku' => 'SSD-1TB-001',
                'description' => 'Portable external SSD with USB 3.1 Gen 2',
                'price' => 149.99,
                'category' => 'Storage',
                'brand' => 'DataStore',
                'supplier_id' => $suppliers[1],
                'is_active' => true,
            ],
            [
                'name' => 'Desk Lamp LED',
                'sku' => 'DL-001',
                'description' => 'Adjustable LED desk lamp with touch control',
                'price' => 39.99,
                'category' => 'Office',
                'brand' => 'LightWorks',
                'supplier_id' => $suppliers[2],
                'is_active' => true,
            ],
            [
                'name' => 'Headphones Bluetooth',
                'sku' => 'HP-BT-001',
                'description' => 'Wireless over-ear headphones with active noise cancellation',
                'price' => 199.99,
                'category' => 'Audio',
                'brand' => 'SoundWave',
                'supplier_id' => $suppliers[3],
                'is_active' => true,
            ],
            [
                'name' => 'Tablet 10"',
                'sku' => 'TAB-10-001',
                'description' => '10-inch tablet with stylus support',
                'price' => 349.99,
                'category' => 'Tablets',
                'brand' => 'TabTech',
                'supplier_id' => $suppliers[4],
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
