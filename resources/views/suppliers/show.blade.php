@extends('layouts.app')
@section('title', $supplier->supplier_name)
@section('content')

<a href="{{ route('suppliers.index') }}" class="back-link">← Back to Suppliers</a>

<div class="topbar">
    <h1 class="page-title"><span>{{ $supplier->supplier_name }}</span></h1>
</div>

<div class="detail-grid">
    <div class="info-card">
        <div class="info-card-header">
            <h2>{{ $supplier->supplier_name }}</h2>
            <p>Supplier Details</p>
        </div>
        <div class="info-body">
            <div class="info-row">
                <span class="info-label">Supplier Code</span>
                <span class="info-value" style="font-family:monospace">{{ $supplier->supplier_code }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value" style="font-size:0.82rem">{{ $supplier->contact_email }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Contact No.</span>
                <span class="info-value">{{ $supplier->contact_number }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Products Supplied</span>
                <span class="info-value">{{ $supplier->products->count() }}</span>
            </div>
        </div>
    </div>

    <div>
        <div class="section-title">Products Supplied</div>
        <div class="table-card">
            @if($supplier->products->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    No products supplied yet.
                </div>
            @else
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity Delivered</th>
                        <th>Delivery Reference</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($supplier->products as $product)
                    <tr>
                        <td>
                            <a href="{{ route('products.show', $product->id) }}" style="color:var(--orange);text-decoration:none;font-weight:600">
                                {{ $product->product_name }}
                            </a>
                        </td>
                        <td><span class="badge badge-green">+{{ $product->pivot->quantity }}</span></td>
                        <td style="font-family:monospace;font-size:0.82rem;color:var(--muted)">{{ $product->pivot->delivery_reference }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>
@endsection