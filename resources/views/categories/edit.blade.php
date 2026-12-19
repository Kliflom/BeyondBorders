@extends('layouts.main')

@section('title', 'Edit Category')

@section('content')

<div class="container page-section">

    <a href="{{ route('categories.index') }}" class="text-link">
        &larr; Back to Categories
    </a>

    <div class="page-heading mt-3">

        <div>
            <h1>Edit Category</h1>
            <p>Update your category details.</p>
        </div>

    </div>

    <div class="travel-card form-card narrow-form">

        <form action="{{ route('categories.update', $category->id) }}" method="POST">

            @csrf
            @method('PUT')

            @include('categories._form')

            <div class="form-actions">

                <a href="{{ route('categories.index') }}" class="btn btn-outline-forest">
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