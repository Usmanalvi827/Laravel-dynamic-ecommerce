@php
    $settings = get_genneral_setting();
@endphp

@extends('Frontend.layouts.Main')
@section('title')
    contact-us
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

    <!-- Contact-Sec-Open -->
    <section>
        <div class="contact-pg wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="con-hed">
                            <h2 class="mb-5">{{$content_contact->heading}}</h2>
                            <p>
                               {{$content_contact->text}}
                            </p>
                            <div class="main-con d-flex mt-5">
                                <div class="con-icon">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div class="con-txt">
                                    <p class="mb-0">Email :</p>
                                    <p class="mb-0">{{ $settings->email }}</p>
                                </div>
                            </div>

                            <div class="main-con d-flex mt-5">
                                <div class="con-icon">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div class="con-txt">
                                    <p class="mb-0">Phone :</p>
                                    <p class="mb-0">{{ $settings->phone }}</p>
                                </div>
                            </div>

                            <div class="main-con d-flex mt-5">
                                <div class="con-icon">
                                    <i class="fa-solid fa-address-book"></i>
                                </div>
                                <div class="con-txt">
                                    <p class="mb-0">Address :</p>
                                    <p class="mb-0">{{ $settings->address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7 mt-5 mt-lg-0">
                        <div class="con-sec">
                            <h2 class="mb-5">Contact Us</h2>

                            @if (session('message'))
                                <div class="alert alert-success">
                                    {{ session('message') }}
                                </div>
                            @endif



<form action="{{ route('admin.contact-us-submit') }}" method="POST">
    @csrf
    <div class="con-form">
        <!-- Name -->
        <input type="text" class="form-control" name="name" placeholder="Name" />
        @error('name')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        <!-- Email -->
        <input type="email" class="form-control" name="email" placeholder="Email" />
        @error('email')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        <!-- Address -->
        <input type="text" class="form-control" name="address" placeholder="Address" />
        @error('address')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        <!-- Phone Number -->
        <input type="text" class="form-control" name="phonenum" placeholder="Phone Number" />
        @error('phonenum')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

    </div>

    <!-- Submit Button -->
    <div class="form-btn mt-3">
        <button type="submit" name="submit">Submit</button>
    </div>
</form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact-Sec-Close -->
@endsection
