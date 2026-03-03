<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['product_code' => 'PRD-001', 'product_name' => 'Ballpen', 'price' => 8.00, 'current_stock' => 0],
            ['product_code' => 'PRD-002', 'product_name' => 'Notebook', 'price' => 35.00, 'current_stock' => 0],
            ['product_code' => 'PRD-003', 'product_name' => 'Folder', 'price' => 15.00, 'current_stock' => 0],
            ['product_code' => 'PRD-004', 'product_name' => 'Stapler', 'price' => 85.00, 'current_stock' => 0],
            ['product_code' => 'PRD-005', 'product_name' => 'Highlighter', 'price' => 25.00, 'current_stock' => 0],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}