@extends('admin.layout')

@section('content')

<h2 class="mb-4">Dashboard</h2>

<div class="row mb-4">

    <div class="col-md-4">
        <div class="card-box bg-blue">
            <h4>Total Products</h4>
            <h2>{{ $totalProducts }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box bg-green">
            <h4>Total Categories</h4>
            <h2>{{ $totalCategories }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box bg-yellow">
            <h4>Total Orders</h4>
            <h2>{{ $totalOrders }}</h2>
        </div>
    </div>

</div>

<div class="row">

    <!-- Latest Products -->
    <div class="col-md-6">
        <div class="card shadow p-3">
            <h5>Latest Products</h5>

            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($latestProducts as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->price }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

    <!-- Latest Orders -->
    <div class="col-md-6">
        <div class="card shadow p-3">
            <h5>Latest Orders</h5>

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($latestOrders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->status ?? 'Pending' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection