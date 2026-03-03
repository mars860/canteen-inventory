@extends('layouts.app')
@section('title', 'New Stock Entry')
@section('content')

<a href="{{ route('products.index') }}" class="back-link">← Back to Products</a>

<div class="topbar">
    <h1 class="page-title">New <span>Stock Entry</span></h1>
</div>

@if($errors->any())
    <div class="alert alert-error">
        ✕ Please fix the following errors:
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-card">
    <div class="form-card-header">
        <h2>📋 Fill in the delivery details below</h2>
    </div>
    <div class="form-body">
        <form method="POST" action="{{ route('stock_entries.store') }}">
            @csrf

            <div class="form-group">
                <label>Product</label>
                <select name="product_id" required>
                    <option value="" disabled selected>Select a product...</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->product_name }} — {{ $product->product_code }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Supplier</label>
                <select name="supplier_id" required>
                    <option value="" disabled selected>Select a supplier...</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->supplier_name }} — {{ $supplier->supplier_code }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Quantity</label>
                <input type="number" name="quantity" min="1" value="{{ old('quantity') }}" placeholder="e.g. 50" required>
            </div>

            <div class="form-group">
                <label>Delivery Reference</label>
                <input type="text" name="delivery_reference" value="{{ old('delivery_reference') }}" placeholder="e.g. DEL-2024-001" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Stock Entry</button>
                <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection