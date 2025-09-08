@extends('Backend.layout.Main-Backend')
@section('title', 'Page Banners')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="bg-light rounded p-4">
        <h4 class="mb-4 text-primary">All Page Banners</h4>

        @if(session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Page Name</th>
                    <th>Heading</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Edit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($page_banner as $banner)
                <tr>
                    <td>{{ $banner->id }}</td>
                    <td>{{ $banner->pagename }}</td>
                    <td>{{ $banner->heading }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $banner->image) }}" width="100">
                    </td>
                    <td>
                        @if($banner->status == 1)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.pagesbanneredit',$banner->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
