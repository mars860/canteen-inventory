<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'supplier_code' => 'SUP-001',
                'supplier_name' => 'National Book Store Supplies',
                'contact_email' => 'nbs@supplies.com',
                'contact_number' => '09171234567',
            ],
            [
                'supplier_code' => 'SUP-002',
                'supplier_name' => 'Excel Office Goods',
                'contact_email' => 'excel@officegoods.com',
                'contact_number' => '09281234567',
            ],
            [
                'supplier_code' => 'SUP-003',
                'supplier_name' => 'Primo School Distributors',
                'contact_email' => 'primo@schooldist.com',
                'contact_number' => '09391234567',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}