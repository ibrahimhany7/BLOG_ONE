
@extends('layouts.master')

@section('title')
    ALL POSTS
@endsection

@section('content')

<div class="container mt-4">

    <!-- Search -->
    <div class="row mb-4">
        <div class="col-md-6 mx-auto">
            <form action="{{ route('posts.index2') }}" method="GET">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by title..."
                        value="{{ request('search') }}"
                    >

                    <button class="btn btn-primary" type="submit">
                        Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Posts -->
    @forelse ($posts as $post)

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-primary text-white">
                <i class="bi bi-file-earmark-text me-2"></i>
                Post Information
            </div>

            <div class="card-body">

                <h4 class="card-title">
                    {{ $post->title }}
                </h4>

                <hr>

                <p class="card-text">
                    {{ $post->description }}
                </p>

            </div>

            <div class="card-footer d-flex justify-content-between text-muted">

                <span>
                    <i class="bi bi-person-circle"></i>
                    {{ $post->user ? $post->user->name : 'Unknown' }}
                </span>

                <span>
                    <i class="bi bi-calendar-event"></i>
                    {{ $post->created_at->format('d M Y - h:i A') }}
                </span>

            </div>

        </div>

    @empty

        <div class="alert alert-warning text-center">
            <i class="bi bi-exclamation-circle"></i>
            No Posts Found.
        </div>

    @endforelse

</div>

@endsection

