@extends('Backend.layout.Main-Backend')

@php($hideFooter = true)

@section('title', 'Banner Update')

@section('content')
    <div class="container-fluid pt-4 px-4  ">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-light rounded p-4 shadow">
                    @if (session()->has('message'))
                        <div class="alert alert-success">
                            {{ session()->get('message') }}
                        </div>
                    @endif
                    <h4 class="mb-4 text-primary">
                        <i class="fa fa-image me-2"></i>Banner Update
                    </h4>
                   <form action="{{ route('admin.bannerFormUpdate', $banner_edit->id) }}" method="POST" enctype="multipart/form-data">

                        @csrf

                        <input type="hidden" name="id" value="{{ $banner_edit->id }}">

                        <!-- Page Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Page Name</label>
                            <input type="name" value="{{ $banner_edit->pagename }}" placeholder="Page Name"
                                class="form-control" name="name">

                        </div>

                        <!-- Banner Text -->
                        <div class="mb-3">
                            <label for="text" class="form-label">Banner Text</label>
                            <textarea name="text" class="form-control" id="text" rows="3" required>{{ $banner_edit->bannerText }}</textarea>

                        </div>

                        <!-- Logo Upload -->
                        <div class="mb-3">
                            <label for="logo" class="form-label">Upload Logo</label>
                            <input type="file" name="logo" class="form-control" id="logo" accept="image/*">
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $banner_edit->bannerlogo) }}" width="100" height="60"
                                    class="rounded">
                            </div>
                        </div>

                        <!-- Banner Image Upload -->
                        <div class="mb-4">
                            <label for="banner_image" class="form-label">Upload Banner Image</label>
                            <input type="file" name="banner_image" class="form-control" id="banner_image"
                                accept="image/*">
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $banner_edit->bannerimage) }}" width="150" height="70"
                                    class="rounded">
                            </div>
                        </div>


                        {{-- Status --}}
                        <select name="status" class="form-select" required>
                            <option value="">-- Select Status --</option>
                            <option value="1" {{ $banner_edit->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $banner_edit->status == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>



                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100">Save Banner</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
