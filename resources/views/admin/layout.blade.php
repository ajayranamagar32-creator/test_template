<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            background: #f4f6f9;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: #1e293b;
            color: white;
            padding: 20px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            padding: 10px;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .sidebar a:hover {
            background: #334155;
            color: white;
        }

        .content {
            flex: 1;
            padding: 20px;
        }

        .card-box {
            border-radius: 12px;
            padding: 20px;
            color: white;
        }

        .bg-blue { background: #3b82f6; }
        .bg-green { background: #10b981; }
        .bg-yellow { background: #f59e0b; }

        table img {
            border-radius: 8px;
        }

        table tr:hover {
    background-color: #f1f5f9;
}

.btn {
    border-radius: 8px;
}

.card {
    border-radius: 12px;
}
    </style>
</head>

<body>

<div class="sidebar">
    <h4>Admin</h4>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.products.index') }}">Products</a>
    <a href="{{ route('admin.categories.index') }}">Categories</a>
    <a href="{{ route('admin.orders.index') }}">Orders</a>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>