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

        <form action="{{ route('activities.store') }}" method="POST">

            @csrf

            @include('activities._form')

            <div class="form-actions">

                <a href="{{ route('activities.index') }}" class="btn btn-outline-forest">
                    Cancel
                </a>

                <button type="submit" class="btn btn-forest">
                    Create Activity
                </button>

            </div>

        </form>

    </div>

</div>

@endsection