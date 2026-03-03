<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\StockEntry;
use App\Models\Product;

class StockEntrySeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            [
                'product_id' => 1,
                'supplier_id' => 1,
                'quantity' => 100,
                'delivery_reference' => 'DEL-2024-001',
            ],
            [
                'product_id' => 2,
                'supplier_id' => 2,
                'quantity' => 200,
                'delivery_reference' => 'DEL-2024-002',
            ],
            [
                'product_id' => 3,
                'supplier_id' => 1,
                'quantity' => 50,
                'delivery_reference' => 'DEL-2024-003',
            ],
            [
                'product_id' => 4,
                'supplier_id' => 3,
                'quantity' => 75,
                'delivery_reference' => 'DEL-2024-004',
            ],
            [
                'product_id' => 5,
                'supplier_id' => 2,
                'quantity' => 150,
                'delivery_reference' => 'DEL-2024-005',
            ],
        ];

        foreach ($entries as $entry) {
            StockEntry::create($entry);

            $product = Product::findOrFail($entry['product_id']);
            $product->current_stock += $entry['quantity'];
            $product->save();
        }
    }
}