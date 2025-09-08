@extends('Backend.layout.Main-Backend')

@php($hideFooter = true)

@section('title', 'Contact List')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4 shadow">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-primary"><i class="fa fa-list me-2"></i>Contact Us Submissions</h4>
                <a href="" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus me-1"></i>Add New
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Phone Number</th>
                            <th>Status</th>
                            <th>Action</th>

                            {{-- <th>Created At</th> --}}

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contact_data as $contact_list)
                            <tr>
                                <td>{{ $contact_list->id }}</td>
                                <td>{{ $contact_list->name }}</td>
                                <td>{{ $contact_list->email }}</td>
                                <td>{{ $contact_list->address }}</td>
                                <td>{{ $contact_list->phonenumber }}</td>

                                <td>
                                    @if ($contact_list->status === '1')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>


                                    <a href="{{ route('contact-delete', $contact_list->id) }}" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this Contact?')"><i class="fa fa-trash"></i></a>

                                </td>


                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
