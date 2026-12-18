@extends('layouts.main')

@section('title', 'Create Trip')

@section('content')

<div class="container page-section">

    <a href="{{ route('trips.index') }}" class="text-link">
        &larr; Back to Trips
    </a>

    <div class="page-heading mt-3">
        <div>
            <h1>Create a Trip</h1>
            <p>Start planning your next adventure.</p>
        </div>
    </div>

    <div class="row">

        <div class="col-lg-7 mb-4">

            <div class="travel-card form-card">

                <form action="{{ route('trips.store') }}" method="POST">

                    @csrf

                    @include('trips._form')

                    <div class="form-actions">

                        <a href="{{ route('trips.index') }}" class="btn btn-outline-forest">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-forest">
                            Create Trip
                        </button>

                    </div>

                </form>

            </div>

        </div>

        <div class="col-lg-5 mb-4 d-none d-lg-block">
            <div class="form-photo"></div>
        </div>

    </div>

</div>

@endsection