{{-- @dd($content_data); --}}

@extends('Backend.layout.Main-Backend')


@section('title', 'Content List')
@php($hideFooter = true)

@section('content')

    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4 shadow">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-primary"><i class="fa fa-list me-2"></i>All Content</h4>

            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Page Name</th>
                            <th>Content Head</th>
                            <th>Short Text</th>
                            <th>Status</th>
                            <th>Action</th>


                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($content_data as $content)
                            <tr>
                                <td>{{ $content->id }}</td>

                                <td>{{ $content->pagename }}</td>
                                <td>{{ $content->heading }}</td>
                                <td>
                                    <textarea class="form-control" rows="2" readonly>{{ $content->text }}</textarea>
                                </td>
                                <td>
                                    @if ($content->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('content-update',$content->id) }}" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>

                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

        </div>
    </div>

@endsection
