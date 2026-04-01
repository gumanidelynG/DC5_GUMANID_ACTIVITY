<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'TechSupply Co.',
                'email' => 'contact@techsupply.com',
                'phone' => '+1-555-0101',
                'address' => '123 Technology Blvd, San Francisco, CA 94105',
                'contact_person' => 'John Smith',
                'is_active' => true,
            ],
            [
                'name' => 'Global Electronics Inc.',
                'email' => 'sales@globalelectronics.com',
                'phone' => '+1-555-0102',
                'address' => '456 Innovation Drive, Austin, TX 78701',
                'contact_person' => 'Sarah Johnson',
                'is_active' => true,
            ],
            [
                'name' => 'Hardware Solutions Ltd.',
                'email' => 'info@hardwaresolutions.com',
                'phone' => '+1-555-0103',
                'address' => '789 Industrial Way, Chicago, IL 60601',
                'contact_person' => 'Michael Brown',
                'is_active' => true,
            ],
            [
                'name' => 'Components Direct',
                'email' => 'orders@componentsdirect.com',
                'phone' => '+1-555-0104',
                'address' => '321 Supply Street, Boston, MA 02108',
                'contact_person' => 'Emily Davis',
                'is_active' => true,
            ],
            [
                'name' => 'Digital Parts Warehouse',
                'email' => 'support@digitalparts.com',
                'phone' => '+1-555-0105',
                'address' => '654 Circuit Road, Seattle, WA 98101',
                'contact_person' => 'David Wilson',
                'is_active' => true,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
