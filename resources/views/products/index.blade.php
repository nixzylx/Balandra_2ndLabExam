@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Products List</h2>
    <a href="{{ route('products.create') }}" class="btn btn-success">Add Product</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Brand Name</th>
            <th>Description</th>
            <th>Price</th>
            <th width="200px">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>{{ $product->description }}</td>
            <td>${{ number_format($product->price, 2) }}</td>
            <td>
                <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary btn-sm">View</a>
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">No products found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
