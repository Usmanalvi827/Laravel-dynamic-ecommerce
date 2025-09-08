@extends('Frontend.layouts.Main')
@section('title')
    about-us
@endsection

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

    <!-- AboutUs-Sec-Open -->
    <section>
        <div class="abt_us wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <h2>{{ $content_about->heading }}</h2>
                        <p>
                            {{ $content_about->text }} </p>
                    </div>
                    <div class="col-lg-6">
                        <div class="abt-img">
                            <img src="{{ asset('Frontend/images/about.png') }}" alt="" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <p>
                            {{ $content_about->description }} </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- AboutUs-Sec-Close -->
@endsection
