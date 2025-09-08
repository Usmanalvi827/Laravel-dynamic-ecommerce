@extends('Frontend.layouts.Main')

@section('content')

 <!-- Banner-sec Open -->
    <section class="banner-sec-all">
        <div class="ban-img">
            <img src="{{ asset('storage/' . $bannerpage->image) }}" alt="Banner Image" />
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 d-flex justify-content-center align-items-center text-center banner-content">
                        <h1>{{$bannerpage->heading}}</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Banner-sec Close -->

<div class="container my-5">




    <h2 class="mb-4">🛒 Your Cart</h2>

    @if(session('cart') && count(session('cart')) > 0)
        <table class="table table-bordered">
            <thead class="table-primary text-center">
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp

                @foreach(session('cart') as $id => $item)
                   @php
    // Remove any commas or symbols and convert to number
    $price = floatval(preg_replace('/[^\d.]/', '', $item['price']));
  $qty = (int) $item['quantity'];
    $subtotal = $price * $qty;
    $total += $subtotal;
@endphp

                    <tr class="text-center align-middle">
                        <td>{{ $item['name'] }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $item['image']) }}" width="60" height="60" class="rounded">
                        </td>
                        <td>Rs. {{ number_format($price, 0) }}</td>
                        <td>{{number_format($qty)  }}</td>
                        <td>Rs. {{ number_format($subtotal, 0) }}</td>
                        <td>
                            <a href="{{ route('cart.remove', $id) }}" class="btn btn-sm btn-danger">Remove</a>
                        </td>
                    </tr>
                @endforeach

                <tr class="text-end fw-bold">
                    <td colspan="4"></td>
                    <td>Total: Rs. {{ number_format($total, 0) }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
<!-- Checkout Button -->
<div class="text-end mt-4">
    <a href="{{ route('checkout') }}" class="btn btn-success px-4 py-2">
        Proceed to Checkout
    </a>
</div>
    @else
        <div class="alert alert-info">Your cart is empty.</div>
    @endif

</div>

@endsection
