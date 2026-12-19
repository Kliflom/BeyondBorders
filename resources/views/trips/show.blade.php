@extends('layouts.main')

@section('title', 'Trip Details')

@section('content')

<div class="container page-section">

    <div class="d-flex justify-content-between align-items-center flex-wrap">

        <a href="{{ route('trips.index') }}" class="text-link mb-2">
            &larr; Back to Trips
        </a>

        <div class="d-flex flex-wrap">

            <a href="{{ route('trips.edit', $trip->id) }}"
               class="btn btn-forest mr-2 mb-2">
                Edit Trip
            </a>

            <a href="{{ route('trips.destroy', $trip->id) }}"
               class="btn btn-outline-danger btn-delete mb-2">
                Delete Trip
            </a>

        </div>

    </div>

    <form id="form-delete" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>

    <section class="trip-banner mt-3">

        <p>{{ $trip->destination }}</p>

        <h1>{{ $trip->name }}</h1>

        <p class="mb-0">
            {{ $trip->start_date }} - {{ $trip->end_date }}
        </p>

    </section>

    <div class="travel-card mt-4">

        <h2>Travel Budget</h2>

        <div class="budget-box mt-3">
            <small>Total Budget</small>
            <h2>&euro;{{ $trip->budget }}</h2>
        </div>

    </div>

    <div class="page-heading mt-4">

        <h2>Trip Activities</h2>

        <a href="{{ route('activities.create') }}" class="btn btn-forest">
            + Add Activity
        </a>

    </div>

    <div class="travel-card table-responsive">

        <table class="table mb-0">

            <thead>
                <tr>
                    <th>Activity</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Estimated Cost</th>
                </tr>
            </thead>

            <tbody>

                @forelse($trip->activities as $activity)

                    <tr>
                        <td>{{ $activity->name }}</td>
                        <td>{{ $activity->category->name ?? 'Uncategorised' }}</td>
                        <td>{{ $activity->activity_date }}</td>
                        <td>&euro;{{ $activity->estimated_cost }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            No activities yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection