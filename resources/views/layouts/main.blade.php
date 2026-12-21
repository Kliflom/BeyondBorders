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

                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    Home
                </a>

                <a href="{{ route('trips.index') }}"
                   class="{{ request()->routeIs('trips.*') ? 'active' : '' }}">
                    Trips
                </a>

                <a href="{{ route('activities.index') }}"
                   class="{{ request()->routeIs('activities.*') ? 'active' : '' }}">
                    Activities
                </a>

                <a href="{{ route('categories.index') }}"
                   class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    Categories
                </a>

            </div>

        </div>
    </nav>

    <main>

        @if(session('message') || session('error'))

            <div class="container pt-4">

                @if(session('message'))

                    <div class="alert alert-success mb-0" role="status">
                        {{ session('message') }}
                    </div>

                @endif

                @if(session('error'))

                    <div class="alert alert-danger mb-0" role="alert">
                        {{ session('error') }}
                    </div>

                @endif

            </div>

        @endif

        @yield('content')

    </main>

    <footer class="site-footer">
        <div class="container">
            <strong>BeyondBorders</strong>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>