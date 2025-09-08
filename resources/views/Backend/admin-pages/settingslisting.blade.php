@extends('Backend.layout.Main-Backend')

@section('title', 'General Settings Listing')

@php($hideFooter = true)

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="bg-light rounded p-4 shadow">
        <h4 class="mb-4 text-primary">
            <i class="fa fa-table me-2"></i> Settings Listing
        </h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Logo</th>
                        <th>Website Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Top Notice</th>
                        <th>Footer</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data_settings as $key => $setting)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><img src="{{ asset('storage/' . $setting->logo) }}" width="60"></td>
                        <td>{{ $setting->website_name }}</td>
                        <td>{{ $setting->email }}</td>
                        <td>{{ $setting->phone }}</td>
                        <td>{{ $setting->top_notice }}</td>
                        <td>{{ $setting->footer_text }}</td>
                        <td>
                            <a href="{{ route("admin.updatesettingEdit",$setting->id) }}" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
