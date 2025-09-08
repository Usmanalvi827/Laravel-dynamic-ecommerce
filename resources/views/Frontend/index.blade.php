{{-- @dd($banner->all()); --}}
{{-- @dd($product->all()); --}}
{{-- @dd($best->all()) --}}

@extends('Frontend.layouts.Main')
@section('title')
    index-page
@endsection

@section('content')
    <!-- Banner-Sec-Open -->
    <section class="banner-sec">
        <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
               <div class="carousel-indicators">
    @foreach ($banner as $index => $banner_data)
        <button type="button"
            data-bs-target="#carouselExampleCaptions"
            data-bs-slide-to="{{ $index }}"
            class="{{ $loop->first ? 'active' : '' }}"
            aria-current="{{ $loop->first ? 'true' : 'false' }}"
            aria-label="Slide {{ $index + 1 }}">
        </button>
    @endforeach
</div>

            </div>
            <div class="carousel-inner">
                @foreach ($banner as $banner_data)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $banner_data->bannerimage) }}" class="d-block w-100"
                            alt="Banner Image" />
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="carousel-caption d-none d-md-block">
                                        <img src="{{ asset('storage/' . $banner_data->bannerlogo) }}" alt="Logo" />
                                        <h1>{{ $banner_data->bannerText }}</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>
    <!-- Banner-Sec-Close -->

    <!-- ProductSec-Open -->
    <section>
        <div class="prd_sec wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <div class="prd_hed">
                            <h2>{{ $content[0]->heading }}</h2>
                            <p>
                                {{ $content[0]->text }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row mt-5">

                    @foreach ($product as $product_data)
                        <div class="col-lg-3 col-md-6">
                            <div class="prd-items">
                              <a href="{{ route('product.detail', $product_data->id) }}">
    <img src="{{ asset('storage/' . $product_data->image) }}" alt="" />
</a>

                                <div class="prd_txt_con">
                                    <div class="prd_txt">
                                        <p>{{ $product_data->name }}</p>
                                        <p>{{ $product_data->description }}</p>
                                    </div>
                                    <div class="price_txt d-flex justify-content-between">
                                        <a href="#">{{ $product_data->price }}</a>
                                        <a href="{{ route('products') }}"><img src="{{ asset('Frontend/images/bag.png') }}"
                                                alt="" /></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>
    <!-- ProductSec-Close -->

    <!-- Theme-Sec-Open -->
    <section>
        <div class="theme_sec">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="theme-img">
                            <img src="{{ asset('storage/' . $content[1]->image) }}" alt="Content Image"
                                class="img-fluid" />
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="theme-txt">
                            <h3>{{ $content[1]->heading }}</h3>


                            {!! $content[1]->text !!}


                            <p class="mb-5">
                                {{ $content[1]->description }}
                            </p>


                            <a href="{{ route('products') }}">
                                <span>
                                    <img src="{{ asset('Frontend/images/right-arrow.png') }}" alt="right-arrow" />
                                </span>
                                Shop Now
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Theme-Sec-Close -->

    <!-- Seller-Sec-Open -->
    <section>
        <div class="seller-sec wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <div class="seller_hed">
                            <h2>{{ $content[3]->heading }}</h2>
                            <p>
                                {{ $content[3]->text }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row mt-5">

                    @foreach ($best as $best_is)
                        <div class="col-lg-3 col-md-6">
                            <div class="prd-items">
                                                    <a href="{{ route('product.detail', $best_is->id) }}">
    <img src="{{ asset('storage/' .$best_is->image) }}" alt="" />
</a>
                                <div class="prd_txt_con">
                                    <div class="prd_txt">
                                        <p>{{ $best_is->name }}</p>
                                        <p>{{ $best_is->description }}</p>
                                    </div>
                                    <div class="price_txt d-flex justify-content-between">
                                        <a href="#">{{ $best_is->price }}</a>
                                        <a href="#"><img src="{{ asset('Frontend/images/bag.png') }}"
                                                alt="" /></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach


                </div>
            </div>
        </div>
    </section>
    <!-- Seller-Sec-Close -->

    <!-- Testimonials-Sec-Open -->
    <section>
        <div class="testimonial_sec">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <div class="testi_hed">
                            <h2>{{$content[3]->heading }}</h2>
                            <p>
                                {{ $content[3]->text }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row text-center mt-5">
                    <div class="col-lg-12">
                        <div class="testi_sec">
                            @foreach ($testimonail as $testimonial)
                                <div class="testi_clients">
                                    <div class="testi_para">
                                        <img src="{{ asset('storage/' . $testimonial->image) }}"
                                            alt="{{ $testimonial->name }}" />
                                        <h5>{{ $testimonial->name }}</h5>
                                        <p>{{ $testimonial->designation }}</p>
                                        <div class="testi-icons">
                                            @for ($i = 1; $i <= $testimonial->rating; $i++)
                                                <i class="fa-solid fa-star"></i>
                                            @endfor
                                        </div>
                                        <p class="mt-4">
                                            {{ $testimonial->message }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach

                            <!-- Add more testimonial slides here if needed -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonials-Sec-Close -->
@endsection
