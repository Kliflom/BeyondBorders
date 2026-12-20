@extends('layouts.main')

@section('title', 'Edit Activity')

@section('content')

<div class="container page-section">

    <a href="{{ route('activities.index') }}" class="text-link">
        &larr; Back to Activities
    </a>

    <div class="page-heading mt-3">

        <div>
            <h1>Edit Activity</h1>
            <p>Update your travel activity details.</p>
        </div>

    </div>

    <div class="travel-card form-card narrow-form">

        <form action="{{ route('activities.update', $activity->id) }}" method="POST">

            @csrf
            @method('PUT')

            @include('activities._form')

            <div class="form-actions">

                <a href="{{ route('activities.index') }}" class="btn btn-outline-forest">
                    Cancel
                </a>

                <button type="submit" class="btn btn-forest">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

@endsection