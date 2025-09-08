@extends('Backend.layout.Main-Backend')

@php($hideFooter = true)

@section('title', 'Add Product')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="bg-light rounded p-4 shadow">
                <h4 class="mb-4 text-primary">
                    <i class="fa fa-plus me-2"></i> Add New Product
                </h4>

                <form action="{{ route("add-products") }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Page Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" name="name" id="name" placeholder="Enter Product Name" class="form-control" required>
                    </div>

                    <!-- Price -->
                    <div class="mb-3">
                        <label for="text" class="form-label">Price</label>
                        <input type="text" name="price" id="price" placeholder="Enter Price" class="form-control" required>
                    </div>

             <!-- Description -->
                    <div class="mb-3">
                        <label for="text" class="form-label">Description</label>
                        <input type="text" name="description" id="text" placeholder="Enter Product Description" class="form-control" required>
                    </div>

<!-- Long Description -->
<div class="mb-3">
    <label for="longdescription" class="form-label">Long Description</label>
    <textarea name="longdescription" id="longdescription" class="form-control" rows="5" placeholder="Enter detailed product description" required></textarea>
</div>


                    <!-- Product Image Upload -->
                    <div class="mb-3">
                        <label for="product_image" class="form-label">Upload Product Image</label>
                        <input type="file" name="image" class="form-control" id="product_image" accept="image/*" required>
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="">-- Select Status --</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>



  <!-- Is_Best -->
                    <div class="mb-4">
                        <label for="best" class="form-label">Status</label>
                        <select name="best" class="form-select" required>
                            <option value="">-- Select Best --</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-100">Save Product</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
