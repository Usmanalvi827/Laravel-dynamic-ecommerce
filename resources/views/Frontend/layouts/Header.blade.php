@php
    $settings = get_genneral_setting();
@endphp

<!-- Header-Section-Open-->
<header>
    <!-- TopBar-Sec-Open -->
    <div class="top-bar">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text">
                        <p>{{ $settings->top_notice }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- TopBar-Sec-Close -->
    <!-- NavBar-Sec-Open -->
    <div class="nav-hed">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <img src="{{ asset('Frontend/images/navlogo.png') }}" alt="" />
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <!-- <span class="navbar-toggler-icon"></span> -->
                    <i class="fa-solid fa-bars-staggered navbar-toggler-icon icon-nav"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-5 mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{ route('homepage') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('about-us') }}">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('products') }}">Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('checkout') }}">Check Out</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('contact-us') }}">Contact Us</a>
                        </li>
                        <li class="nav-item ms-3">

                            <a href="{{ route('cart.view') }}" class="btn btn-sm"
                                style="background-color: #973315; color: white; border: none; border-radius: 4px;">
                                🛒 View Cart
                            </a>
                        </li>


                    </ul>
                </div>
            </div>
        </nav>
    </div>
    <!-- NavBar-Sec-Close -->
</header>
<!-- Header-Section-Close-->
