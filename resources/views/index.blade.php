@extends('layout')

@section('title', 'Home')

@section('content')
<section class="hero bg-gradient py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold">Welcome to Tournament Platform</h1>
                <p class="lead">Join competitive gaming tournaments, win prizes, and climb the global leaderboard.</p>
                @guest
                    <div class="mt-4">
                        <a href="/register" class="btn btn-primary btn-lg me-2">Get Started</a>
                        <a href="/how-it-works" class="btn btn-outline-primary btn-lg">Learn More</a>
                    </div>
                @else
                    <a href="/tournaments" class="btn btn-primary btn-lg">Browse Tournaments</a>
                @endguest
            </div>
            <div class="col-lg-6 text-center">
                <div class="feature-icon">🎮</div>
            </div>
        </div>
    </div>
</section>

<section class="featured-tournaments py-5">
    <div class="container">
        <h2 class="mb-4">Featured Tournaments</h2>
        <div class="row">
            @forelse($tournaments ?? [] as $tournament)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $tournament->name }}</h5>
                            <p class="card-text">
                                <strong>Game:</strong> {{ $tournament->game }}<br>
                                <strong>Entry Fee:</strong> ৳{{ $tournament->entry_fee }}<br>
                                <strong>Prize Pool:</strong> ৳{{ $tournament->prize_pool }}
                            </p>
                            <a href="/tournaments/{{ $tournament->id }}" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <p>No tournaments available yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
