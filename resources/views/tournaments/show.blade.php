@extends('layout')

@section('title', $tournament->name)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <h1>{{ $tournament->name }}</h1>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Tournament Details</h5>
                    <ul class="list-unstyled">
                        <li><strong>Game:</strong> {{ $tournament->game }}</li>
                        <li><strong>Entry Fee:</strong> ৳{{ number_format($tournament->entry_fee, 2) }}</li>
                        <li><strong>Prize Pool:</strong> ৳{{ number_format($tournament->prize_pool, 2) }}</li>
                        <li><strong>Start Date:</strong> {{ $tournament->start_date->format('M d, Y H:i') }}</li>
                        <li><strong>Status:</strong> <span class="badge bg-info">{{ ucfirst($tournament->status) }}</span></li>
                        <li><strong>Available Slots:</strong> {{ $tournament->available_slots }}/{{ $tournament->max_slots }}</li>
                    </ul>
                </div>
            </div>

            @if($tournament->rules)
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Rules</h5>
                        {{ $tournament->rules }}
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <h5>Registered Players ({{ $tournament->registered_count }})</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Player</th>
                                    <th>Joined At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tournament->players as $player)
                                    <tr>
                                        <td>{{ $player->name }}</td>
                                        <td>{{ $player->pivot->joined_at->format('M d, Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-muted">No players registered yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @auth
                @if(!$tournament->players()->where('user_id', auth()->id())->exists())
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Join Tournament</h5>
                            <p class="text-muted">Entry Fee: ৳{{ number_format($tournament->entry_fee, 2) }}</p>
                            <p>Current Balance: ৳{{ number_format(auth()->user()->wallet->balance, 2) }}</p>
                            <form action="/tournaments/{{ $tournament->id }}/join" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100" @if($tournament->available_slots <= 0) disabled @endif>
                                    @if($tournament->available_slots > 0)
                                        Join Now
                                    @else
                                        Tournament Full
                                    @endif
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="alert alert-success">
                        ✓ You are registered for this tournament
                    </div>
                @endif
            @else
                <div class="card">
                    <div class="card-body">
                        <p class="mb-0"><a href="/login" class="btn btn-primary w-100">Login to Join</a></p>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection
