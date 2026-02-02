@extends('layout')

@section('title', 'Tournaments')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1>Tournaments</h1>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <form method="GET" action="/tournaments">
                <div class="mb-3">
                    <label class="form-label">Game</label>
                    <input type="text" class="form-control" name="game" placeholder="PUBG, Free Fire..." value="{{ request('game') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="">All</option>
                        <option value="upcoming" {{ request('status') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </form>
        </div>

        <div class="col-md-9">
            <div class="row">
                @forelse($tournaments as $tournament)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $tournament->name }}</h5>
                                <p class="card-text">
                                    <small class="text-muted">
                                        <strong>Game:</strong> {{ $tournament->game }}<br>
                                        <strong>Entry Fee:</strong> ৳{{ number_format($tournament->entry_fee, 2) }}<br>
                                        <strong>Prize Pool:</strong> ৳{{ number_format($tournament->prize_pool, 2) }}<br>
                                        <strong>Status:</strong> <span class="badge bg-info">{{ ucfirst($tournament->status) }}</span><br>
                                        <strong>Slots:</strong> {{ $tournament->registered_count }}/{{ $tournament->max_slots }}
                                    </small>
                                </p>
                                <a href="/tournaments/{{ $tournament->id }}" class="btn btn-primary btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <p class="text-muted">No tournaments found.</p>
                    </div>
                @endforelse
            </div>

            <nav>
                {{ $tournaments->links() }}
            </nav>
        </div>
    </div>
</div>
@endsection
