<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'BeyondBorders')</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jasny-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>

    <nav class="site-navbar">
        <div class="container nav-container">

            <a class="brand" href="{{ route('home') }}">
                Beyond<span>Borders</span>
            </a>

            <div class="nav-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('trips.index') }}">Trips</a>
                <a href="{{ route('activities.index') }}">Activities</a>
                <a href="{{ route('categories.index') }}">Categories</a>

                <a class="btn btn-forest" href="{{ route('trips.create') }}">
                    + New Trip
                </a>
            </div>

        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <strong>BeyondBorders</strong>
            <p class="mb-0">Plan your next adventure.</p>
        </div>
    </footer>

</body>
</html>