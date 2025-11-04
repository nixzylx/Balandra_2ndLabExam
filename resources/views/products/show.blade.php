@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Product Details</div>

    <div class="card-body">
        <p><strong>Name:</strong> {{ $product->name }}</p>
        <p><strong>Description:</strong> {{ $product->description }}</p>
        <p><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>

        <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>

        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" onclick="return confirm('Delete this product?')">Delete</button>
        </form>
    </div>
</div>
@endsection
