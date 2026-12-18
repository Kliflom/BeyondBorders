@extends('layouts.main')

@section('title', 'Create Category')

@section('content')

<div class="container page-section">

    <a href="{{ route('categories.index') }}" class="text-link">
        &larr; Back to Categories
    </a>

    <div class="page-heading mt-3">

        <div>
            <h1>Create a Category</h1>
            <p>Group similar travel activities together.</p>
        </div>

    </div>

    <div class="travel-card form-card narrow-form">

        <form action="#" method="POST">

            @csrf

            <div class="form-group">

                <label for="name">Category Name</label>

                <input type="text"
                       name="name"
                       id="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       placeholder="e.g. Sightseeing"
                       required>

            </div>

            <div class="form-group">

                <label for="description">Description</label>

                <textarea name="description"
                          id="description"
                          rows="4"
                          class="form-control">{{ old('description') }}</textarea>

            </div>

            <div class="form-actions">

                <a href="{{ route('categories.index') }}" class="btn btn-outline-forest">
                    Cancel
                </a>

                <button type="button" class="btn btn-forest">
                    Create Category
                </button>

            </div>

        </form>

    </div>

</div>

@endsection