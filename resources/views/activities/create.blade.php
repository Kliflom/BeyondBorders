@extends('layouts.main')

@section('title', 'Create Activity')

@section('content')

<div class="container page-section">

    <a href="{{ route('activities.index') }}" class="text-link">
        &larr; Back to Activities
    </a>

    <div class="page-heading mt-3">

        <div>
            <h1>Create an Activity</h1>
            <p>Add an experience to your travel itinerary.</p>
        </div>

    </div>

    <div class="travel-card form-card narrow-form">

        <form action="#" method="POST">

            @csrf

            <div class="form-group">

                <label for="name">Activity Name</label>

                <input type="text"
                       name="name"
                       id="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       placeholder="e.g. Visit the Colosseum"
                       required>

            </div>

            <div class="form-group">

                <label for="description">Description</label>

                <textarea name="description"
                          id="description"
                          rows="3"
                          class="form-control">{{ old('description') }}</textarea>

            </div>

            <div class="form-row">

                <div class="form-group col-md-6">

                    <label for="trip_id">Trip</label>

                    <select class="form-control" name="trip_id" id="trip_id" required>

                        <option value="">Select a Trip</option>

                        @foreach($trips as $id => $name)
                            @if($id)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endif
                        @endforeach

                    </select>

                </div>

                <div class="form-group col-md-6">

                    <label for="category_id">Category</label>

                    <select class="form-control" name="category_id" id="category_id" required>

                        <option value="">Select a Category</option>

                        @foreach($categories as $id => $name)
                            @if($id)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endif
                        @endforeach

                    </select>

                </div>

            </div>

            <div class="form-row">

                <div class="form-group col-md-6">

                    <label for="activity_date">Activity Date</label>

                    <input type="date"
                           class="form-control"
                           name="activity_date"
                           id="activity_date"
                           value="{{ old('activity_date') }}"
                           required>

                </div>

                <div class="form-group col-md-6">

                    <label for="estimated_cost">Estimated Cost (&euro;)</label>

                    <input type="number"
                           class="form-control"
                           name="estimated_cost"
                           id="estimated_cost"
                           value="{{ old('estimated_cost') }}"
                           min="0"
                           step="0.01"
                           required>

                </div>

            </div>

            <div class="form-actions">

                <a href="{{ route('activities.index') }}" class="btn btn-outline-forest">
                    Cancel
                </a>

                <button type="button" class="btn btn-forest">
                    Create Activity
                </button>

            </div>

        </form>

    </div>

</div>

@endsection