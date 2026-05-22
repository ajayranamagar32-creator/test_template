@extends('admin.layout')

@section('content')

<div class="container">
    <h2 class="mb-4">Categories</h2>

    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mb-3">+ Add Category</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow p-3">
        <table class="table table-hover align-middle">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th width="180">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($categories as $cat)
                <tr>
                    <td>{{ $cat->id }}</td>

                    <td>
                        @if($cat->image)
                            <img src="{{ asset('storage/'.$cat->image) }}" width="60">
                        @else
                            <span class="text-muted">No Image</span>
                        @endif
                    </td>

                    <td>{{ $cat->name }}</td>
                    <td>{{ $cat->description }}</td>

                    <td>
                        <a href="{{ route('admin.categories.edit',$cat->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('admin.categories.destroy',$cat->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection