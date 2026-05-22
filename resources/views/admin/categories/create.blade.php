@extends('admin.layout')

@section('content')

<div class="container">
    <h2 class="mb-4">Add Category</h2>

    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow">
        @csrf

        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter category name">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" placeholder="Enter description"></textarea>
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-primary">Save Category</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Back</a>

    </form>
</div>

@endsection