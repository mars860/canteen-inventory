@extends('layouts.app')
@section('title', $product->product_name)
@section('content')

<a href="{{ route('products.index') }}" class="back-link">← Back to Products</a>

<div class="topbar">
    <h1 class="page-title"><span>{{ $product->product_name }}</span></h1>
</div>

<div class="detail-grid">
    <div class="info-card">
        <div class="info-card-header">
            <h2>{{ $product->product_name }}</h2>
            <p>Product Details</p>
        </div>
        <div class="info-body">
            <div class="info-row">
                <span class="info-label">Product Code</span>
                <span class="info-value" style="font-family:monospace">{{ $product->product_code }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Price</span>
                <span class="info-value" style="color:var(--orange)">₱{{ number_format($product->price, 2) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Current Stock</span>
                <span class="info-value" style="color:var(--green)">{{ $product->current_stock }} units</span>
            </div>
            <div class="info-row">
                <span class="info-label">Total Deliveries</span>
                <span class="info-value">{{ $product->suppliers->count() }}</span>
            </div>
        </div>
    </div>

    <div>
        <div class="section-title">Stock Delivery History</div>
        <div class="table-card">
            @if($product->suppliers->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    No deliveries recorded yet.
                </div>
            @else
            <table>
                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th>Quantity</th>
                        <th>Delivery Reference</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($product->suppliers as $supplier)
                    <tr>
                        <td>
                            <a href="{{ route('suppliers.show', $supplier->id) }}" style="color:var(--orange);text-decoration:none;font-weight:600">
                                {{ $supplier->supplier_name }}
                            </a>
                        </td>
                        <td><span class="badge badge-green">+{{ $supplier->pivot->quantity }}</span></td>
                        <td style="font-family:monospace;font-size:0.82rem;color:var(--muted)">{{ $supplier->pivot->delivery_reference }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>
@endsection