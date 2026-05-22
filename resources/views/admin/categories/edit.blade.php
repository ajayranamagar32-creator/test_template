@extends('admin.layout')

@section('content')

<div class="container">
    <h2>Edit Category</h2>

    <form action="{{ route('admin.categories.update',$category->id) }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $category->name }}" class="form-control mb-3">

        <textarea name="description" class="form-control mb-3">{{ $category->description }}</textarea>

        <input type="file" name="image" class="form-control mb-3">

        <button class="btn btn-success">Update</button>
    </form>
</div>

@endsection