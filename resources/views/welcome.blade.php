<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Rice Market</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="welcome-page">
    <div class="welcome-overlay">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card welcome-card shadow-lg border-0">
                        <div class="card-body p-5 text-center">
                            <div class="brand-icon mb-4">
                                <i class="bi bi-shop-window text-primary display-4"></i>
                            </div>
                            <h1 class="fw-bold mb-2">Rice Market</h1>
                            <p class="text-muted mb-5"></p>

                            <div class="d-grid gap-3">
                                @if (Route::has('login'))
                                    @auth
                                        <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                                            <i class=""></i>Enter Dashboard
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                                            Login to Account
                                        </a>

                                        @if (Route::has('register'))
                                            <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg rounded-pill">
                                                Create New Account
                                            </a>
                                        @endif
                                    @endauth
                                @endif
                            </div>
                        </div>
                        <div class="card-footer bg-light border-0 py-3 text-center">
                            <small class="text-muted">Powered by Laravel 11 & SQLite</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>