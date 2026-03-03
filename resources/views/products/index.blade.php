@extends('layouts.app')
@section('title', 'Products')
@section('content')

@if(session('success'))
    <div class="alert alert-success">✓ {{ session('success') }}</div>
@endif

<div class="topbar">
    <h1 class="page-title">All <span>Products</span></h1>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon">📦</div>
        <div class="stat-label">Total Products</div>
        <div class="stat-value">{{ $products->count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🔢</div>
        <div class="stat-label">Total Stock Units</div>
        <div class="stat-value">{{ $products->sum('current_stock') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-label">Average Price</div>
        <div class="stat-value">₱{{ number_format($products->avg('price'), 0) }}</div>
    </div>
</div>

<div class="table-card">
    <div class="table-card-header">
        <h2>Product List</h2>
    </div>
    @if($products->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📭</div>
            No products yet. Add a stock entry to get started!
        </div>
    @else
    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Current Stock</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td style="font-family:monospace;font-size:0.8rem;color:var(--muted)">{{ $product->product_code }}</td>
                <td style="font-weight:600">{{ $product->product_name }}</td>
                <td><span class="badge badge-orange">₱{{ number_format($product->price, 2) }}</span></td>
                <td><span class="badge badge-green">{{ $product->current_stock }} units</span></td>
                <td><a href="{{ route('products.show', $product->id) }}" class="btn btn-ghost btn-sm">View →</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection