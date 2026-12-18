@extends('layouts.main')

@section('title', 'BeyondBorders | Home')

@section('content')

<div class="container page-section">

    <section class="hero">
        <div class="hero-content">

            <h1>Every journey starts<br>with a plan.</h1>

            <p>Discover new places, organise your adventures
                and manage your travel budget.</p>

            <a href="{{ route('trips.create') }}" class="btn btn-cream">
                Plan a Trip
            </a>

            <a href="{{ route('trips.index') }}" class="btn btn-outline-light">
                My Trips
            </a>

        </div>
    </section>

    <section class="mt-5">

        <h2>Manage your adventures</h2>

        <div class="row mt-4">

            <div class="col-md-4 mb-4">
                <div class="travel-card h-100">
                    <h3>Trips</h3>

                    <p>Plan your destinations, dates and travel budget.</p>

                    <a href="{{ route('trips.index') }}" class="text-link">
                        View Trips &rarr;
                    </a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="travel-card h-100">
                    <h3>Activities</h3>

                    <p>Organise the experiences and places you want to explore.</p>

                    <a href="{{ route('activities.index') }}" class="text-link">
                        View Activities &rarr;
                    </a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="travel-card h-100">
                    <h3>Categories</h3>

                    <p>Group your activities into useful travel categories.</p>

                    <a href="{{ route('categories.index') }}" class="text-link">
                        View Categories &rarr;
                    </a>
                </div>
            </div>

        </div>

    </section>

</div>

@endsection