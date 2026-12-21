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

    <form action="{{ route('activities.index') }}" method="GET" class="mb-4">

        <div class="form-row align-items-end">

            <div class="form-group col-md-4 mb-2">

                <label for="category_id">Filter by Category</label>

                <select name="category_id" id="category_id" class="form-control">

                    @foreach($categories as $id => $name)
                        <option value="{{ $id }}" {{ $category_id == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach

                </select>

            </div>

            <div class="form-group col-md-3 mb-2">

                <label for="sort">Sort by</label>

                <select name="sort" id="sort" class="form-control">

                    <option value="">Default order</option>

                    <option value="date" {{ ($sort ?? request('sort')) == 'date' ? 'selected' : '' }}>
                        Date
                    </option>

                    <option value="cost" {{ ($sort ?? request('sort')) == 'cost' ? 'selected' : '' }}>
                        Cost
                    </option>

                </select>

            </div>

            <div class="col-auto mb-2">
                <button type="submit" class="btn btn-forest">
                    Apply
                </button>
            </div>

        </div>

    </form>

    <form id="form-delete" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>

    <div class="travel-card table-responsive">

        <table class="table mb-0">

            <thead>
                <tr>
                    <th>Activity</th>
                    <th>Trip</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Estimated Cost</th>
                    <th class="text-center">Actions</th>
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

                        <td>

                            <div class="d-flex flex-wrap justify-content-center">

                                <a href="{{ route('activities.edit', $activity->id) }}"
                                   class="btn btn-outline-forest mx-1 my-1">
                                    Edit Activity
                                </a>

                                <a href="{{ route('activities.destroy', $activity->id) }}"
                                   class="btn btn-outline-danger btn-delete mx-1 my-1">
                                    Delete Activity
                                </a>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            {{ $category_id ? 'No activities found in this category.' : 'No activities yet.' }}
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection