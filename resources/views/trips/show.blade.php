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

        <div class="row">

            <div class="col-md-4 mt-3">
                <div class="budget-box h-100">

                    <small>Total Budget</small>

                    <h2>&euro;{{ number_format($trip->budget, 2) }}</h2>

                </div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="budget-box h-100">

                    <small>Total Estimated Cost</small>

                    <h2>&euro;{{ number_format($totalCost, 2) }}</h2>

                </div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="budget-box h-100">

                    <small>Remaining Budget</small>

                    <h2 class="{{ $remainingBudget < 0 ? 'text-danger' : '' }}">
                        &euro;{{ number_format($remainingBudget, 2) }}
                    </h2>

                </div>
            </div>

        </div>

        <div class="mt-4">

            @if($trip->budget > 0)

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <span>Budget Used</span>

                    <strong>{{ number_format($percentage, 2) }}%</strong>

                </div>

                <div class="progress budget-progress">

                    <div class="progress-bar
                        @if($percentage >= 100)
                            bg-danger
                        @elseif($percentage >= 80)
                            bg-warning
                        @else
                            bg-success
                        @endif"
                        role="progressbar"
                        style="width: {{ min(max($percentage, 0), 100) }}%;"
                        aria-label="Budget used"
                        aria-valuenow="{{ min(max($percentage, 0), 100) }}"
                        aria-valuemin="0"
                        aria-valuemax="100">
                    </div>

                </div>

            @else

                <p class="text-muted mb-0">
                    Budget usage percentage is unavailable because the budget is &euro;0.00.
                </p>

            @endif

        </div>

        @if($remainingBudget < 0)

            <div class="alert alert-danger mt-3 mb-0" role="alert">

                <strong>Warning:</strong> You are over your travel budget by
                &euro;{{ number_format(abs($remainingBudget), 2) }}.

            </div>

        @endif

        <div class="mt-4">

            <h3>Cost Breakdown by Category</h3>

            <div class="table-responsive">

                <table class="table mb-0">

                    <thead>
                        <tr>
                            <th>Category</th>
                            <th class="text-right">Total Estimated Cost</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categoryTotals as $categoryTotal)

                            <tr>

                                <td>{{ $categoryTotal['name'] }}</td>

                                <td class="text-right">
                                    &euro;{{ number_format($categoryTotal['total'], 2) }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="2" class="text-center text-muted">
                                    No category costs yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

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