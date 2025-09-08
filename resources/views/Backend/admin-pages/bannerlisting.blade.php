{{-- @dd($banner_get->all()); --}}
@extends('Backend.layout.Main-Backend')


@php($hideFooter = true)

@section('title', 'Banner List')

@section('content')

    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4 shadow">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-primary"><i class="fa fa-list me-2"></i>All Banners</h4>
                <a href="{{ route('admin.bannerform') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus me-1"></i>Add New
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Text</th>
                            <th>Logo</th>
                            <th>Banner Image</th>
                            <th>Status</th>

                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($banner_get as $banner_data)
                            <tr>
                                <td>{{ $banner_data->id }}</td>
                                <td>{{ $banner_data->pagename }}</td>
                                <td>{{ $banner_data->bannerText }}</td>
                                <td>
                                    <img src="{{ asset('storage/' . $banner_data->bannerlogo) }}" width="60"
                                        height="60" class="rounded">
                                </td>
                                <td>
                                    <img src="{{ asset('storage/' . $banner_data->bannerimage) }}" width="100"
                                        height="60" class="rounded">
                                </td>
                                <td>
                                    @if ($banner_data->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route("admin.bannerFormUpdate",$banner_data->id) }}" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
                                    <a href="{{ route("banner.delete",$banner_data->id ) }}" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this banner?')"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>



                </table>
            </div>

        </div>
    </div>

@endsection
