<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi ToDo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url("{{ asset('bg.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }
        .card {
            background-color: rgba(255, 255, 255, 0.9); /* putih transparan */
            border-radius: 12px;
        }
        .btn-custom {
            border-radius: 20px;
            font-weight: 500;
        }
        .navbar {
            background-color: rgba(255, 255, 255, 0.85) !important;
        }
        .app-title {
    font-size: 1.8rem;
    font-weight: 800;
    letter-spacing: 1px;
    background: linear-gradient(90deg, #6c757d, #000);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.15);
}

.app-title .highlight {
    color: #28a745; /* Hijau untuk kata ToDo */
    -webkit-text-fill-color: #28a745;
}

    </style>
</head>
<body>
    <nav class="navbar navbar-light shadow-sm mb-4">
        <div class="container">
        <a class="navbar-brand app-title" href="{{ route('todos.index') }}">
    <span class="highlight">ToDo</span> App
</a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
