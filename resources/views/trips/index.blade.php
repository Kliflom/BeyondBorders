@extends('layouts.main')

@section('title', 'My Trips')

@section('content')

<div class="container page-section">

    <div class="page-heading">
        <div>
            <h1>My Trips</h1>
            <p>Manage your upcoming adventures.</p>
        </div>

        <a href="{{ route('trips.create') }}" class="btn btn-forest">
            + New Trip
        </a>
    </div>

    <div class="row">

        @forelse($trips as $trip)

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="travel-card h-100">

                    <p class="destination">{{ $trip->destination }}</p>

                    <h2>{{ $trip->name }}</h2>

                    <p>{{ $trip->start_date }} - {{ $trip->end_date }}</p>

                    <hr>

                    <div class="trip-bottom">

                        <div>
                            <small>Travel Budget</small>
                            <h3>&euro;{{ $trip->budget }}</h3>
                        </div>

                        <a href="{{ route('trips.show', $trip->id) }}"
                           class="btn btn-outline-forest">
                            View Trip
                        </a>

                    </div>

                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="travel-card empty-state">

                    <h2>No trips yet</h2>

                    <p>Create a trip to start planning your adventure.</p>

                    <a href="{{ route('trips.create') }}" class="btn btn-forest">
                        Create Trip
                    </a>

                </div>
            </div>

        @endforelse

    </div>

</div>

@endsection