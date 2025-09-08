{{-- @dd($orders_data); --}}

@extends('Backend.layout.Main-Backend')

@section('title', 'Order Listing')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-light text-center rounded p-4 shadow">
            <div class="d-flex justify-content-between mb-3">
                <h4 class="text-primary"><i class="fa fa-shopping-cart me-2"></i> Order Listing</h4>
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
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Country</th>
                            <th>Zip Code</th>
                            <th>Phone Number </th>
                            <th>Email</th>
                            <th>Payment Type</th>
                            <th>Orders Status</th>

                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($orders_data as $order)
                            <tr>



                                <td>{{ $order->id }}</td>
                                <td>{{ $order->firstname }}</td>
                                <td>{{ $order->lastname }}</td>
                                <td>{{ $order->country }}</td>
                                <td>{{ $order->address }}</td>
                                <td>{{ $order->phonenumber }}</td>
                                <td>{{ $order->email }}</td>
                                <td>{{ $order->payment_type }}</td>
<td>
    @if ($order->status === "pending")
        <a href="{{ route('ordersStatus', $order->id) }}"
           class="btn btn-sm btn-warning rounded-pill px-3">
            Pending
        </a>
    @elseif ($order->status === "dispatched")
        <a href="{{ route('ordersStatus', $order->id) }}"
           class="btn btn-sm btn-info rounded-pill px-3">
            Dispatched
        </a>
    @elseif ($order->status === "delivered")
        <span class="btn btn-sm btn-success rounded-pill px-3">
            Delivered
        </span>
    @endif
</td>


                                <td>
                                    <a href="{{ route('orders-items-customer',$order->id)  }}" class="btn btn-sm btn-warning"><i class="fa fa-eye"></i></a>

                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
