{{-- @dd($product_data); --}}


@extends('Backend.layout.Main-Backend')


@php($hideFooter = true)

@section('title', 'Product Listing')

@section('content')

    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4 shadow">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-primary"><i class="fa fa-list me-2"></i>All Products</h4>
                <a href="{{ route('productform') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus me-1"></i>Add New
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Description</th>

                            <th>Product Image</th>
                            <th>Status</th>
                            <th>Best</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($product_data as $products_data)
                            <tr>
                                <td>{{ $products_data->id }}</td>

                                <td>{{ $products_data->name }}</td>
                                <td>{{ $products_data->price }}</td>
                                <td>{{ $products_data->description }}</td>

                                <td>
                                    <img src="{{ asset('storage/' . $products_data->image) }}" width="60" height="60"
                                        class="rounded">
                                </td>



                                <td>
                                    @if ($products_data->status == 1)
                                        <a href="{{ route('productsStatusactive', $products_data->id) }}">
                                            <span  class="btn btn-sm btn-success rounded-pill px-3">Active</span>
                                        </a>
                                    @else
                                        <a href="{{ route('productsStatusactive', $products_data->id) }}">
                                            <span    class="btn btn-sm btn-danger rounded-pill px-3">Inactive</span>
                                        </a>
                                    @endif
                                </td>


                                <td>
                                    @if ($products_data->is_best == 1)
                                        <a href="{{ route('productsactive', $products_data->id) }}"
                                            class="btn btn-sm btn-success rounded-pill px-3">
                                            Yes
                                        </a>
                                    @else
                                        <a href="{{ route('productsactive', $products_data->id) }}"
                                            class="btn btn-sm btn-danger rounded-pill px-3">
                                            No
                                        </a>
                                    @endif
                                </td>














                                <td>
                                    <a href="{{ route('product-edit', $products_data->id) }}"
                                        class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
                                    <a href="{{ route('delete.products', $products_data->id) }}"
                                        class="btn btn-sm btn-danger" onclick="return confirm('Delete this banner?')"><i
                                            class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>



                </table>
            </div>

        </div>
    </div>

@endsection
