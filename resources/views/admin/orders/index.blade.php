@extends('admin.layout')

@section('content')
<style>
body{
    background:#f4f6f9;
    font-family:Arial, Helvetica, sans-serif;
}

/* SUCCESS MESSAGE */
.alert-success{
    background:#d4edda;
    color:#155724;
    padding:12px;
    border-radius:6px;
    margin-bottom:15px;
}

/* TABLE */
.order-table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* HEADER */
.order-table th{
    background:#f8f9fa;
    padding:14px;
    text-align:left;
    font-size:14px;
    border-bottom:2px solid #dee2e6;
}

/* ROWS */
.order-table td{
    padding:14px;
    border-bottom:1px solid #eee;
    font-size:14px;
}

.order-table tr:hover{
    background:#f8f9fa;
}

/* PRODUCT IMAGE */
.product-img{
    width:45px;
    height:45px;
    object-fit:cover;
    border-radius:4px;
    border:1px solid #ddd;
}

/* STATUS */
.status{
    padding:5px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    color:white;
}

.pending{background:#f39c12;}
.processing{background:#007bff;}
.shipping{background:#6f42c1;}
.delivered{background:#28a745;}

/* BUTTON */
.btn{
    padding:6px 10px;
    border:none;
    border-radius:4px;
    font-size:12px;
    cursor:pointer;
    color:white;
    margin-right:5px;
}

.btn-processing{background:#007bff;}
.btn-shipping{background:#6f42c1;}
.btn-delivered{background:#28a745;}
</style>

@if(session('success'))
<div class="alert-success">
    {{ session('success') }}
</div>
@endif

<table class="order-table">
    <thead>
        <tr>
            <th>S.N</th>
            <th>Customer</th>
            <th>Products</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>#{{ $order->id }}</td>
            <td>{{ $order->user->name }}</td>
            
            <!-- Loop through order items -->
            <td>
                @foreach($order->orderItems as $item)
                    <div style="margin-bottom:5px;">
                        <strong>{{ $item->product->name }}</strong> 
                        x {{ $item->quantity }}
                        <br>
                        <img src="{{ asset('storage/'.$item->product->image) }}" class="product-img">
                    </div>
                @endforeach
            </td>

            <td>
                <span class="status {{ $order->status }}">
                    {{ ucfirst($order->status) }}
                </span>
            </td>

            <td>
                @php
                    $statusFlow = [
                        'pending'=>'processing',
                        'processing'=>'shipping',
                        'shipping'=>'delivered',
                        'delivered'=>null
                    ];
                    $nextStatus = $statusFlow[$order->status];
                @endphp

                @if($nextStatus)
                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <input type="hidden" name="status" value="{{ $nextStatus }}">
                        <button class="btn btn-{{ $nextStatus }}">
                            {{ ucfirst($nextStatus) }}
                        </button>
                    </form>
                @else
                    <span class="done-text">Completed</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection