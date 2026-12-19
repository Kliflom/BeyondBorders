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

        <form action="{{ route('categories.store') }}" method="POST">

            @csrf

            @include('categories._form')

            <div class="form-actions">

                <a href="{{ route('categories.index') }}" class="btn btn-outline-forest">
                    Cancel
                </a>

                <button type="submit" class="btn btn-forest">
                    Create Category
                </button>

            </div>

        </form>

    </div>

</div>

@endsection