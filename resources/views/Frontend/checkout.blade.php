@extends('Frontend.layouts.Main')
@section('title')
    CheckOut-page
@endsection

@section('content')

    <!-- Banner-sec Open -->
    <section class="banner-sec-all">
        <div class="ban-img">
            <img src="{{ asset('storage/' . $bannerpage->image) }}" alt="Banner Image" />
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 d-flex justify-content-center align-items-center text-center banner-content">
                        <h1>{{ $bannerpage->heading }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Banner-sec Close -->

    <!-- CheckOut-Sec-Open -->
    <section>
        <div class="checkout wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="checkout-form">
                            <h2>Billing Details</h2>
                            <form action="{{ route('user.checkout') }}" method="POST">
                                @csrf
                                <div class="form-sec mt-5">
                                    <div class="row">


                                        <div class="col-lg-6">
                                            <div class="form-name">
                                                <label for="">First Name</label>
                                                <input type="text" name="firstName" class="form-control" />
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-name">
                                                <label for="">Last Name</label>
                                                <input type="text" name="lastName" class="form-control" />
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-inputs mt-4">
                                        <label for="">Country </label>
                                        <input name="country" type="text" class="form-control" placeholder="Pakistan" />
                                    </div>

                                    <div class="form-inputs mt-4">
                                        <label for="">Street Address</label>
                                        <input name="address" type="text" class="form-control" placeholder="Street-56" />
                                    </div>


                                    <div class="row mt-4">
                                        <div class="col-lg-6">
                                            <div class="form-name">
                                                <label for="">ZIP</label>
                                                <input type="text" maxlength="4" name="zipcode" class="form-control" />
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-name">
                                                <label for="">Phone Number</label>
                                                <input type="tel" maxlength="11" name="number" class="form-control" required="" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-inputs mt-4">
                                        <label for="">Email Address</label>
                                        <input name="email" type="email" class="form-control" placeholder="Email@"
                                            required="" />
                                    </div>
                                </div>



                        </div>
                    </div>


                    <div class="col-lg-4 mt-5 mt-lg-0">
                        <div class="order-sec">
                            <h2>Your Order</h2>
                            <h3>Products</h3>
                            <hr class="mt-4" />

                            @php $total = 0; @endphp

                            @if (session('cart') && count(session('cart')) > 0)
                                @foreach (session('cart') as $item)
                                    @php
                                        $price = floatval(preg_replace('/[^\d.]/', '', $item['price']));
                                        $qty = (int) $item['quantity'];
                                        $subtotal = $price * $qty;
                                        $total += $subtotal;
                                    @endphp

                                    <div class="checkout-txt d-flex justify-content-between">
                                        <p>{{ $item['name'] }} × {{ $qty }}</p>
                                        <p>Rs. {{ number_format($subtotal, 0) }}</p>
                                    </div>
                                @endforeach

                                <div class="checkout-txt d-flex justify-content-between mt-3">
                                    <h5>Total</h5>
                                    <p class="fw-bold">Rs. {{ number_format($total, 0) }}</p>
                                </div>
                            @else
                                <div class="alert alert-info mt-3">Your cart is empty.</div>
                            @endif

                            <div class="checkout-txt d-flex justify-content-between mt-3">

                            </div>
                            <hr />
                            <div class="shipping-sec mt-4">
                                <h3>Shipping</h3>

                                <p>
                                    Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                                    sed do eiusmod tempor incididunt ut labore et dolore magna
                                    aliqua. Ut enim ad minim veniam.
                                </p>

                                <div class="ship-box mt-4">
                                    <input type="radio" name="pick" value="Bank" />
                                    <p>Direct Bank Transfer</p>
                                </div>


                                <div class="ship-box">
                                    <input type="radio" name="pick" value="Payment" />
                                    <p>Cash Payment</p>
                                </div>

                                <div class="ship-box">
                                    <input type="radio" name="pick" value="Dilevery" />
                                    <p>Cash On Dilevery</p>
                                </div>

                                <div class="ship-box">
                                    <input type="radio" name="pick" value="PayPal" />
                                    <p>PayPal</p>
                                </div>

                                <hr />
                                <div class="form-btn">
                                    <button>Submit</button>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CheckOut-Sec-Close -->

@endsection
