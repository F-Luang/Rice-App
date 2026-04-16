<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rice Market</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="dashboard-wrapper">
        <aside class="sidebar shadow">
            <div class="sidebar-header">
                <h4 class="text-white m-0">Rice Market</h4>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a href="{{ route('rice.index') }}" class="nav-item {{ request()->routeIs('rice.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam me-2"></i> Rice Menu
                </a>
                <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                    <i class="bi bi-cart-check me-2"></i> Orders
                </a>
                <a href="{{ route('payments.history') }}" class="nav-item {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card me-2"></i> Payments
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <div class="container-fluid p-4">
                {{ $slot }} </div>
        </main>
    </div>
</body>
</html>