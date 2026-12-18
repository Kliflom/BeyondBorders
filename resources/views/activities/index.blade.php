@extends('layouts.main')

@section('title', 'Activities')

@section('content')

<div class="container page-section">

    <div class="page-heading">

        <div>
            <h1>Activities</h1>
            <p>Organise your travel experiences.</p>
        </div>

        <a href="{{ route('activities.create') }}" class="btn btn-forest">
            + New Activity
        </a>

    </div>

    <div class="travel-card table-responsive">

        <table class="table mb-0">

            <thead>
                <tr>
                    <th>Activity</th>
                    <th>Trip</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Estimated Cost</th>
                </tr>
            </thead>

            <tbody>

                @forelse($activities as $activity)

                    <tr>

                        <td>
                            <strong>{{ $activity->name }}</strong>

                            <small class="d-block text-muted">
                                {{ $activity->description }}
                            </small>
                        </td>

                        <td>{{ $activity->trip->name ?? 'Not assigned' }}</td>

                        <td>{{ $activity->category->name ?? 'Uncategorised' }}</td>

                        <td>{{ $activity->activity_date }}</td>

                        <td>&euro;{{ $activity->estimated_cost }}</td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            No activities yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection