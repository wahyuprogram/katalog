<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-custom-green { background-color: #2e7d32 !important; }
        .text-custom-green { color: #2e7d32 !important; }
        .btn-custom-green { background-color: #2e7d32; color: white; border: none; }
        .btn-custom-green:hover { background-color: #1b5e20; color: white; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-custom-green mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">🌿 Aplikasi Katalog</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="ms-auto d-flex flex-column flex-lg-row mt-3 mt-lg-0">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-light me-2 mb-2 mb-lg-0">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-light text-custom-green fw-bold">Register</a>
                @else
                    <a href="/" class="btn btn-outline-light me-2 mb-2 mb-lg-0">Lihat Katalog</a>
                    
                    @if(auth()->user()->role == 'admin')
                        <a href="{{ route('products.index') }}" class="btn btn-light text-custom-green fw-bold me-2 mb-2 mb-lg-0">Data Produk</a>
                    @endif
                    
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf 
                        <button type="submit" class="btn btn-danger w-100">Logout ({{ auth()->user()->name }})</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>
    <div class="container pb-5">
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @yield('content')
    </div>
</body>
</html>