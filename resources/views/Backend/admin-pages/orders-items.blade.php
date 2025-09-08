{{-- @dd($orders_data); --}}


@extends('Backend.layout.Main-Backend')

@section('title', 'Order Items Listing')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-light text-center rounded p-4 shadow">
            <div class="d-flex justify-content-between mb-3">
                <h4 class="text-primary"><i class="fa fa-shopping-cart me-2"></i> Order Items</h4>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle table-hover mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th>#</th>
                            <th>Order Id</th>
                            <th>Customer Name</th>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Price </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders_data as $order)
                        <tr>
                            <td>{{ $order->id }} </td>
                            <td>{{ $order->order_id }} </td>
                            <td>{{ $order->customer_name }} </td>
                            <td>{{ $order->product->name  }} </td>
                            <td>{{ $order->quantity }} </td>
                        <td>{{ $order->price }} </td>
                    </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
