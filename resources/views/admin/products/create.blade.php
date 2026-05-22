@extends('admin.layout')

@section('content')
<div class="container">
    <h2>Add Product</h2>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow">
        @csrf

        <label>Category</label>
        <select name="category_id" class="form-control mb-3">
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>

        <label>Name</label>
        <input type="text" name="name" class="form-control mb-3">

        <label>Description</label>
        <textarea name="description" class="form-control mb-3"></textarea>

        <label>Price</label>
        <input type="number" name="price" class="form-control mb-3">

        <label>Stock</label>
        <input type="number" name="stock" class="form-control mb-3">

        <label>Image</label>
        <input type="file" name="image" class="form-control mb-3">

        <button class="btn btn-primary">Save Product</button>
    </form>
</div>
@endsection