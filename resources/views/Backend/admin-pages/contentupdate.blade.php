@extends('Backend.layout.Main-Backend')

@php($hideFooter = true)

@section('title', 'Update Content')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="bg-light rounded p-4 shadow">
                <h4 class="mb-4 text-primary">
                    <i class="fa fa-edit me-2"></i> Update Content Section
                </h4>

@if(session()->has('message'))
    <div class="alert alert-success">
        {{ session()->get('message') }}
    </div>
@endif

                <form action="{{ route('contentupdate', $content->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Page Name -->
                    <div class="mb-3">
                        <label for="pagename" class="form-label">Page Name</label>
                        <input type="text" name="pagename" value="{{ $content->pagename }}" class="form-control">
                    </div>

                    <!-- Heading -->
                    <div class="mb-3">
                        <label for="heading" class="form-label">Heading</label>
                        <input type="text" name="heading" value="{{ $content->heading }}" class="form-control">
                    </div>

                    <!-- Text -->
                    <div class="mb-3">
                        <label for="text" class="form-label">Text</label>
                        <textarea name="text" rows="3" class="form-control">{{ $content->text }}</textarea>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" rows="3" class="form-control">{{ $content->description }}</textarea>
                    </div>

                    <!-- Current Image -->
                    <div class="mb-3">
                        <label class="form-label">Current Image</label><br>
                        @if ($content->image)
                            <img src="{{ asset('storage/' . $content->image) }}" width="100" class="rounded mb-2">
                        @else
                            <p class="text-muted">No image uploaded.</p>
                        @endif
                    </div>

                    <!-- Upload New Image -->
                    <div class="mb-3">
                        <label for="image" class="form-label">Upload New Image (optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="1" {{ $content->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $content->status == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-success w-100">Update Content</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
