@extends('admin.layout')

@section('content')
<div class="container">
    <h2>Edit Product</h2>

    <form action="{{ route('admin.products.update',$product->id) }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow">
        @csrf
        @method('PUT')

        <select name="category_id" class="form-control mb-3">
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <input type="text" name="name" value="{{ $product->name }}" class="form-control mb-3">

        <textarea name="description" class="form-control mb-3">{{ $product->description }}</textarea>

        <input type="number" name="price" value="{{ $product->price }}" class="form-control mb-3">

        <input type="number" name="stock" value="{{ $product->stock }}" class="form-control mb-3">

        <input type="file" name="image" class="form-control mb-3">

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection