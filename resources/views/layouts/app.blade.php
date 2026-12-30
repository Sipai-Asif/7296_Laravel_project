<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bonafide Certificates')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fa; }
        .navbar-brand { letter-spacing: .3px; }
        @page { size: A4 landscape; margin: 0; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            main.container { max-width: none; padding: 0; margin: 0; }
            .bcert-wrap { max-width: none !important; width: 297mm; border: 0 !important; box-shadow: none !important; }
            .alert { display: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-dark bg-primary mb-4 no-print">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('bonafide.index') }}">
            <i class="bi bi-patch-check-fill me-1"></i> Bonafide Certificate System
        </a>
        <a href="{{ route('bonafide.create') }}" class="btn btn-light btn-sm">
            <i class="bi bi-plus-lg"></i> New Certificate
        </a>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
