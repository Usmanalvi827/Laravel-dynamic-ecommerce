@extends('Backend.layout.Main-Backend')

@php($hideFooter = true)

@section('title', 'Update Testimonial')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="bg-light rounded p-4 shadow">
                <h4 class="mb-4 text-primary">
                    <i class="fa fa-edit me-2"></i> Update Testimonial
                </h4>

                <form action="{{ route("testiupdate",$testimonial->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

 <input type="hidden" name="id" value="{{ $testimonial->id }}">
                    <!-- Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" id="name" value="{{ $testimonial->name }}" class="form-control" required>
                    </div>

                    <!-- Designation -->
                    <div class="mb-3">
                        <label for="designation" class="form-label">Designation</label>
                        <input type="text" name="designation" id="designation" value="{{ $testimonial->designation }}" class="form-control" required>
                    </div>

                    <!-- Rating -->
                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <select name="rating" class="form-select" required>
                            <option value="">-- Select Rating --</option>
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ $testimonial->rating == $i ? 'selected' : '' }}>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>

                    <!-- Message -->
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="3" required>{{ $testimonial->message }}</textarea>
                    </div>

                    <!-- Current Image -->
                    <div class="mb-3">
                        <label class="form-label">Current Image</label><br>
                        <img src="{{ asset('storage/' . $testimonial->image) }}" width="100" class="rounded mb-2">
                    </div>

                    <!-- Upload New Image -->
                    <div class="mb-3">
                        <label for="image" class="form-label">Change Image (optional)</label>
                        <input type="file" name="image" class="form-control" id="image" accept="image/*">
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="1" {{ $testimonial->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $testimonial->status == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-success w-100">Update Testimonial</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
