@extends('layouts.main')

@section('title', 'Edit Trip')

@section('content')

<div class="container page-section">

    <a href="{{ route('trips.show', $trip->id) }}" class="text-link">
        &larr; Back to Trip
    </a>

    <div class="page-heading mt-3">
        <div>
            <h1>Edit Trip</h1>
            <p>Update the details of your upcoming adventure.</p>
        </div>
    </div>

    <div class="row">

        <div class="col-lg-7 mb-4">
            <div class="travel-card form-card">

                <form action="{{ route('trips.update', $trip->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    @include('trips._form')

                    <div class="form-actions">

                        <a href="{{ route('trips.show', $trip->id) }}"
                           class="btn btn-outline-forest">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-forest">
                            Save Changes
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