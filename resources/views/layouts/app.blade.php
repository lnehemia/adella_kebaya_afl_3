<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adella Kebaya - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .bg { background-color: #3a2611 !important; }
        .text { color: #3a2611 !important; }
        .btn { 
            background-color: #713f09; 
            border-color: #713f09;
            color: white;
        }
        .btn:hover {
            background-color: #3a2611;
            border-color: #3a2611;
            color: white;
        }
        .border { border-color: #713f09 !important; }
        .min-h-screen { min-height: 100vh; }
        .pagination .page-link {
        color: #3a2611;
        border-color: #713f09;
        }

        .pagination .page-link:hover {
            background-color: #3a2611;
            color: white;
            border-color: #3a2611;
        }

        .pagination .page-item.active .page-link {
            background-color: #713f09;
            border-color: #713f09;
            color: white;
        }

        .pagination .page-item.disabled .page-link {
            color: #aaa;
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }

        .dashboard-stat-card {
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dashboard-action-card {
            height: 220px;
            display: flex;
            flex-direction: column;
        }

        .dashboard-action-card .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .dashboard-action-card .btn {
            flex-shrink: 0;
        }

        .custom-dropdown {
            border-color: #713f09 !important;
            color: #ffffff !important;
        }

        .custom-dropdown:hover,
        .custom-dropdown:focus,
        .custom-dropdown:active {
            background-color: #713f09 !important;
            border-color: #713f09 !important;
            color: white !important;
        }

        .custom-dropdown.show {
            background-color: #713f09 !important;
            border-color: #713f09 !important;
            color: white !important;
        }

        .custom-dropdown-menu {
            border: 1px solid #713f09;
            box-shadow: 0 0.5rem 1rem rgba(113, 63, 9, 0.15);
        }

        .custom-dropdown-menu .dropdown-item {
            color: #3a2611;
            padding: 0.5rem 1rem;
        }

        .custom-dropdown-menu .dropdown-item:hover,
        .custom-dropdown-menu .dropdown-item:focus {
            background-color: #713f09;
            color: white;
        }

        .custom-dropdown-menu .dropdown-item:active {
            background-color: #5a3207;
            color: white;
        }

        .custom-dropdown-menu form .dropdown-item {
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-h-screen">

    @include('partials.navbar')

    <main class="flex-grow-1 container my-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>