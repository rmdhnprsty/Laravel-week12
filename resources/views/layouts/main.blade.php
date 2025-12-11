<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tokoku App</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f2f5; }
        .nav-link { font-weight: 500; }
        .nav-link.active { font-weight: 700; border-bottom: 2px solid white; }
    </style>
</head>
<body>

   <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top" style="background: linear-gradient(90deg, #0d6efd 0%, #0a58ca 100%);">
    <div class="container">
        
        <a class="navbar-brand fw-bold" href="{{ route('products.dashboard') }}">
            <i class="bi bi-shop-window"></i> TOKOKU
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.dashboard') }}">
                        <i class="bi bi-grid-fill"></i> Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}">
                        <i class="bi bi-table"></i> Admin
                    </a>
                </li>

                @if(session('user'))
                <li class="nav-item ms-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm text-primary fw-bold px-3 rounded-pill">
                            Logout
                        </button>
                    </form>
                </li>
                @endif

            </ul>
        </div>
    </div>
</nav>

    <div style="min-height: 80vh;">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>