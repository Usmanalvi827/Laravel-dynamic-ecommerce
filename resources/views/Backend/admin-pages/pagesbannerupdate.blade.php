@extends('Backend.layout.Main-Backend')
@section('title', 'Edit Page Banner')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="bg-light rounded p-4">
        <h4 class="mb-4 text-primary">Edit Banner for "{{ $banner->pagename }}"</h4>

        <form action="{{ route('admin.pagebanner.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Heading</label>
                <input type="text" name="heading" value="{{ $banner->heading }}" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Current Image</label><br>
                <img src="{{ asset('storage/' . $banner->image) }}" width="120">
            </div>

            <div class="mb-3">
                <label class="form-label">Change Image (optional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="1" {{ $banner->status == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ $banner->status == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Update Banner</button>
        </form>
    </div>
</div>
@endsection
