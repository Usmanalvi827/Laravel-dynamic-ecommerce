{{-- @dd($productsCount); --}}

@extends('Backend.layout.Main-Backend')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="bg-light rounded d-flex align-items-center justify-content-center p-4 mb-4">
        <h2 class="text-primary">Welcome to Website Admin Dashboard</h2>
    </div>

    {{-- Overview Cards --}}
<div class="container-fluid pt-4 px-4">
    <div class="mb-4 text-end">
        <a href="{{ route('homepage') }}" target="_blank" class="btn btn-primary shadow px-4 py-2">
            <i class="fa fa-globe me-2"></i> Visit Website
        </a>
    </div>

    <div class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-tshirt fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Products</p>
                    <h6 class="mb-0">{{$products}}</h6>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-comment-dots fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Testimonials</p>
                    <h6 class="mb-0">{{$testimonials}}</h6>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-star fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Best Sellers</p>
                    <h6 class="mb-0">{{$best_seller}}</h6>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-tags fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Product Details</p>
                    <h6 class="mb-0"></h6>
                </div>
            </div>
        </div>
    </div>
</div>


            <!-- Ecommerce Overview End -->



</div>
@endsection
