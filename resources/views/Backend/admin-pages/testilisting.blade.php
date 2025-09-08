{{-- @dd($testimonial_data->all()); --}}

@extends('Backend.layout.Main-Backend')

@section('title', 'Testimonial Listing')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="bg-light text-center rounded p-4 shadow">
        <div class="d-flex justify-content-between mb-3">
            <h4 class="text-primary"><i class="fa fa-comments me-2"></i> Testimonials</h4>
            <a href="{{ route("testiform") }}" class="btn btn-success">Add New Testimonial</a>
        </div>

        @if (session('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('message') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle table-hover mb-0">
                <thead class="table-secondary">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Stars</th>
                        <th>Message</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($testimonial_data as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->designation }}</td>
                            <td>
                                @for($i = 0; $i < $item->rating; $i++)
                                    <i class="fa fa-star text-warning"></i>
                                @endfor
                            </td>
                            <td>{{ Str::limit($item->message, 50) }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $item->image) }}" width="60" class="rounded">
                            </td>
                            <td>
                                <span class="badge {{ $item->status ? 'bg-success' : 'bg-danger' }}">
                                    {{ $item->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route("testiedit",$item->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">No testimonials found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
