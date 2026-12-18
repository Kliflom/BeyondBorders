@extends('layouts.main')

@section('title', 'BeyondBorders | Home')

@section('content')

<div class="container page-section home-page">

    <section class="hero">

        <div class="hero-content">

            <h1>Every journey starts<br class="d-none d-md-block"> with a plan.</h1>

            <p>Discover new places, organise your adventures
                and manage your travel budget.</p>

            <a href="{{ route('trips.create') }}" class="btn btn-cream">
                Plan a Trip
            </a>

        </div>

    </section>

    <section class="adventures-section">

        <h2>Manage your adventures</h2>

        <div class="row">

            <div class="col-md-4 mb-4">
                <div class="travel-card home-card h-100">

                    <svg class="card-icon" viewBox="0 0 64 64" aria-hidden="true">
                        <rect x="7" y="17" width="36" height="36" rx="5"/>
                        <path d="M17 17v-6a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v6"/>
                        <path d="M17 18v34 M33 18v17"/>
                        <circle class="icon-fill" cx="46" cy="45" r="13"/>
                        <path d="m51 39-3 9-9 3 3-9z"/>
                    </svg>

                    <h3>Trips</h3>

                    <p>Manage your itineraries, dates and travel budgets.</p>

                    <a href="{{ route('trips.index') }}" class="text-link">
                        View Trips &rarr;
                    </a>

                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="travel-card home-card h-100">

                    <svg class="card-icon" viewBox="0 0 64 64" aria-hidden="true">
                        <circle cx="36" cy="11" r="5"/>
                        <path d="M29 20 23 35l10 9v13"/>
                        <path d="M23 35 18 46 8 56"/>
                        <path d="M29 20 40 33h11 M51 30v28"/>
                        <path d="m27 20-8-3-8 17 9 4 6-12"/>
                    </svg>

                    <h3>Activities</h3>

                    <p>Organise the experiences and places you want to explore.</p>

                    <a href="{{ route('activities.index') }}" class="text-link">
                        View Activities &rarr;
                    </a>

                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="travel-card home-card h-100">

                    <svg class="card-icon" viewBox="0 0 64 64" aria-hidden="true">
                        <path d="M8 32 32 8h19a4 4 0 0 1 4 4v19L31 55a4 4 0 0 1-6 0L8 38a4 4 0 0 1 0-6z"/>
                        <circle cx="44" cy="19" r="3.5"/>
                    </svg>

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