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

    <form id="form-delete" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>

    <div class="row">

        @forelse($categories as $category)

            <div class="col-md-6 col-lg-4 mb-4">

                <div class="travel-card category-card h-100 d-flex flex-column">

                    <h2>{{ $category->name }}</h2>

                    <p>{{ $category->description }}</p>

                    <div class="d-flex flex-wrap mt-auto">

                        <a href="{{ route('categories.edit', $category->id) }}"
                           class="btn btn-outline-forest mr-2 mb-2">
                            Edit Category
                        </a>

                        <a href="{{ route('categories.destroy', $category->id) }}"
                           class="btn btn-outline-danger btn-delete mb-2">
                            Delete Category
                        </a>

                    </div>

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