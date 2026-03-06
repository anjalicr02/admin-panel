<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <!-- Favicon / Tab Logo -->
    <link rel="icon" href="{{ asset('images/logo.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body>

<!-- Top Header -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid d-flex justify-content-between">

        <span class="navbar-brand">Admin Panel</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>

    </div>
</nav>


<div class="container-fluid">
    <div class="row">

        <!-- LEFT SIDEBAR -->
        <div class="col-md-2 bg-light vh-100 p-3">

            <ul class="nav flex-column">

                <li class="nav-item mb-2">
                    <a href="{{ route('dashboard') }}" class="nav-link fw-bold text-dark fs-5">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('companies.index') }}" class="nav-link fw-bold text-dark fs-5">
                        <i class="bi bi-building me-2"></i> Companies
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('employees.index') }}" class="nav-link fw-bold text-dark fs-5">
                        <i class="bi bi-people me-2"></i> Employees
                    </a>
                </li>
             </ul>

    </div>

    <!-- MAIN CONTENT -->
    <div class="col-md-10 p-4">

        @yield('content')

    </div>

    </div>
</div>

</body>
</html>