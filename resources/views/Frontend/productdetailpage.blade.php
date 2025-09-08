{{-- @dd($product); --}}

@extends('Frontend.layouts.Main')
@section('Product Details')
    product-page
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

    <!-- Product Detail Section -->
    <section class="product-detail-page  py-5">
        <div class="container">
            <!-- Product Main Info -->
            <div class="row g-4 align-items-center">
                <!-- Image -->
                <div class="col-lg-6">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Product-Image"
                        class="img-fluid rounded shadow-sm" />
                </div>

                <!-- Info -->
                <div class="col-lg-6">
                    <h2 class="fw-bold">{{ $product->name }}</h2>

                    <h4 class="text-primary mt-3">
                        {{ $product->price }}
                    </h4>

                    <p class="mt-3">
                        {{ $product->description }}
                    </p>
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Quantity and Cart -->
                    <div class="d-flex align-items-center mt-4 gap-3">
                        <label for="qty" class="fw-semibold">Quantity</label>
                        <input type="number" id="qty" min="1" value="1" class="form-control w-auto"
                            style="max-width: 80px" />


                        <form action="{{ route('add.to.cart', $product->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button class="btn btn-dark">
                                <i class="fa fa-shopping-cart me-2"></i> Add to Cart
                            </button>
                        </form>

                    </div>


                </div>
            </div>

            <!-- Description & Reviews Tabs -->
            <div class="row mt-5">
                <div class="col-lg-12">
                    <!-- Nav Pills -->
                    <ul class="nav nav-pills justify-content-center mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="desc-tab" data-bs-toggle="pill" data-bs-target="#desc"
                                type="button">
                                Description
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="review-tab" data-bs-toggle="pill" data-bs-target="#review"
                                type="button">
                                Reviews ({{ $product->reviews->count() }})
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="pills-tabContent">
                        <!-- Description Tab -->
                        <div class="tab-pane fade show active" id="desc" role="tabpanel">
                            <div class="bg-light p-4 rounded shadow-sm">
                                <h5>Description</h5>
                                <p>{{ $product->longdescription }}</p>
                            </div>
                        </div>

                        <!-- Review Tab -->
                        <div class="tab-pane fade" id="review" role="tabpanel">
                            <div class="bg-light p-4 rounded shadow-sm">
                                <h5>Write a Review</h5>
                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                <form action="{{ route('submit.review', $product->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Your Name</label>
                                        <input type="text" class="form-control" name="name" id="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="review" class="form-label">Your Review</label>
                                        <textarea class="form-control" name="review" id="review" rows="4" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit Review</button>
                                </form>

                                @if ($product->reviews->count())
                                    <hr>
                                    <h4 class="mb-4">Customer Reviews ({{ $product->reviews->count() }})</h4>

                                    @foreach ($product->reviews->sortByDesc('created_at') as $review)
                                        <div class="mb-3 p-3 bg-light border rounded shadow-sm">
                                            <div class="d-flex justify-content-between">
                                                <h6 class="mb-1 text-primary">{{ $review->name }}</h6>
                                                <small
                                                    class="text-muted">{{ $review->created_at->format('d M, Y') }}</small>
                                            </div>
                                            <p class="mb-0">{{ $review->review }}</p>
                                        </div>
                                    @endforeach
                                @endif


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Script to toggle sections -->
    <script>
        function showSection(section) {
  document.getElementById("description").classList.add("d-none");
            document.getElementById("reviews").classList.add("d-none");
            document.getElementById(section).classList.remove("d-none");
        }
    </script>

    <!-- Product-Detail-Page -->
@endsection
