@extends('Backend.layout.Main-Backend')

@php($hideFooter = true)

@section('title', 'Update Product')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-light rounded p-4 shadow">
                    <h4 class="mb-4 text-primary">
                        <i class="fa fa-edit me-2"></i> Update Product
                    </h4>

                    <form action="{{ route('update.products', $product_data->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('POST') <!-- or PUT if you're using PUT method in route -->

                        <!-- Product Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name</label>
                            <input type="text" name="name" id="name" value="{{ $product_data->name }}"
                                class="form-control" required>
                        </div>

                        <!-- Price -->
                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="text" name="price" id="price" value="{{ $product_data->price }}"
                                class="form-control" required>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" name="description" id="description"
                                value="{{ $product_data->description }}" class="form-control" required>
                        </div>



                        <!-- Long Description -->
                        <div class="mb-3">
                            <label for="longdescription" class="form-label">Long Description</label>
                            <textarea name="longdescription" id="longdescription" class="form-control" rows="5"
                                placeholder="Enter detailed product description" required> {{ $product_data->longdescription }}</textarea>
                        </div>


                        <!-- Product Image Upload -->
                        <div class="mb-3">
                            <label for="product_image" class="form-label">Product Image</label>
                            <input type="file" name="image" class="form-control" id="product_image" accept="image/*">
                            @if ($product_data->image)
                                <img src="{{ asset('storage/' . $product_data->image) }}" width="100"
                                    class="mt-2 rounded">
                            @endif
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Select Status --</option>
                                <option value="1" {{ $product_data->status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $product_data->status == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>



                        <!-- Is Best -->
                        <div class="mb-4">
                            <label for="best" class="form-label">Best Seller</label>
                            <select name="best" class="form-select" required>
                                <option value="">-- Select Option --</option>
                                <option value="1" {{ $product_data->is_best == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $product_data->is_best == 0 ? 'selected' : '' }}>No</option>
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-success w-100">Update Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
