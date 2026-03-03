@extends('layouts.app')
@section('title', 'Suppliers')
@section('content')

<div class="topbar">
    <h1 class="page-title">All <span>Suppliers</span></h1>
</div>

<div class="table-card">
    <div class="table-card-header">
        <h2>Supplier List</h2>
    </div>
    @if($suppliers->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">🏭</div>
            No suppliers yet.
        </div>
    @else
    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Supplier Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suppliers as $supplier)
            <tr>
                <td style="font-family:monospace;font-size:0.8rem;color:var(--muted)">{{ $supplier->supplier_code }}</td>
                <td style="font-weight:600">{{ $supplier->supplier_name }}</td>
                <td style="color:var(--muted);font-size:0.85rem">{{ $supplier->contact_email }}</td>
                <td style="font-size:0.85rem">{{ $supplier->contact_number }}</td>
                <td><a href="{{ route('suppliers.show', $supplier->id) }}" class="btn btn-ghost btn-sm">View →</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection