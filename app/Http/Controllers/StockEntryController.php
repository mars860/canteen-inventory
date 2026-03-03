<?php
namespace App\Http\Controllers;
use App\Models\StockEntry;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class StockEntryController extends Controller
{
    public function create()
    {
        $products = Product::all();
        $suppliers = Supplier::all();
        return view('stock_entries.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'         => 'required|exists:products,id',
            'supplier_id'        => 'required|exists:suppliers,id',
            'quantity'           => 'required|integer|min:1',
            'delivery_reference' => 'required|unique:stock_entries,delivery_reference',
        ]);

        StockEntry::create($request->all());

        $product = Product::findOrFail($request->product_id);
        $product->current_stock += $request->quantity;
        $product->save();

        return redirect()->route('products.index')->with('success', 'Stock entry saved!');
    }
}