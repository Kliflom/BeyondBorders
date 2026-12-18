@extends('layouts.main')

@section('title', 'Categories')

@section('content')

<div class="container page-section">

    <div class="page-heading">

        <div>
            <h1>Categories</h1>
            <p>Keep your travel activities organised.</p>
        </div>

        <a href="{{ route('categories.create') }}" class="btn btn-forest">
            + New Category
        </a>

    </div>

    <div class="row">

        @forelse($categories as $category)

            <div class="col-md-6 col-lg-4 mb-4">

                <div class="travel-card category-card h-100">

                    <h2>{{ $category->name }}</h2>

                    <p>{{ $category->description }}</p>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="travel-card empty-state">

                    <h2>No categories yet</h2>

                    <p>Create a category to organise your activities.</p>

                    <a href="{{ route('categories.create') }}" class="btn btn-forest">
                        Create Category
                    </a>

                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection