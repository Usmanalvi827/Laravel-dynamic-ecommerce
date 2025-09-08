{{-- @dd($orderItems->all()); --}}

@extends('Backend.layout.Main-Backend')

@section('title', 'Order Items Listing')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="bg-light text-center rounded p-4 shadow">
        <div class="d-flex justify-content-between mb-3">
            <h4 class="text-primary"><i class="fa fa-shopping-cart me-2"></i> Order Items</h4>
        </div>

        @if (session('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('message') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle table-hover mb-0">
                <thead class="table-secondary">
                    <tr>
                        <th>#</th>
                        <th>Customer Name</th>
                        <th>Product ID</th>
                        <th>Quantity</th>
                        <th>Ordered At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orderItems as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->order->firstname ?? 'N/A' }}</td>
                            <td>{{ $item->product_id }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ $item->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No order items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
