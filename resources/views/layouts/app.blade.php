<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title', 'AutoCare') | AutoCare</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">

        <div class="container">

            <a class="navbar-brand fw-bold"
               href="{{ route('dashboard') }}">
                AutoCare
            </a>

            <div class="navbar-nav flex-row flex-wrap gap-3">

                <a class="nav-link text-white"
                   href="{{ route('dashboard') }}">
                    Dashboard
                </a>

                <a class="nav-link text-white"
                   href="{{ route('vehicles.index') }}">
                    Vehicles
                </a>

                <a class="nav-link text-white"
                   href="{{ route('service-types.index') }}">
                    Service Types
                </a>

                <a class="nav-link text-white"
                   href="{{ route('service-records.index') }}">
                    Service Records
                </a>

            </div>

        </div>

    </nav>

    <main class="container py-4">

        @include('partials.alerts')

        @yield('content')

    </main>

    <footer class="text-center text-muted py-4">
        AutoCare - Vehicle Maintenance Management System
    </footer>

</body>
</html>