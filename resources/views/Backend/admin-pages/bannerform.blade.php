@extends('Backend.layout.Main-Backend')

@php($hideFooter = true)

@section('title', 'Add Banner')

@section('content')
    <div class="container-fluid pt-4 px-4  ">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-light rounded p-4 shadow">
@if(session()->has('message'))
    <div class="alert alert-success">
        {{ session()->get('message') }}
    </div>
@endif
                    <h4 class="mb-4 text-primary">
                        <i class="fa fa-image me-2"></i> Add Banner Content
                    </h4>
                    <form action="{{ route('admin.bannerFormSubmit') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Page Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Page Name</label>
                            <input type="name" placeholder="Page Name" class="form-control" name="name">

                        </div>

                        <!-- Banner Text -->
                        <div class="mb-3">
                            <label for="text" class="form-label">Banner Text</label>
                            <textarea name="text" class="form-control" id="text" rows="3" placeholder="Enter banner description"
                                required></textarea>
                        </div>

                        <!-- Logo Upload -->
                        <div class="mb-3">
                            <label for="logo" class="form-label">Upload Logo</label>
                            <input type="file" name="logo" class="form-control" id="logo" accept="image/*"
                                required>
                        </div>

                        <!-- Banner Image Upload -->
                        <div class="mb-4">
                            <label for="banner_image" class="form-label">Upload Banner Image</label>
                            <input type="file" name="banner_image" class="form-control" id="banner_image"
                                accept="image/*" required>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Select Status --</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>


                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100">Save Banner</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
