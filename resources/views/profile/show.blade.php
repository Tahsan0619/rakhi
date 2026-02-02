@extends('layout')

@section('title', 'Profile')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    @if(auth()->user()->profile_picture)
                        <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" class="rounded-circle mb-3" width="150">
                    @else
                        <div class="bg-light rounded-circle mx-auto mb-3" style="width: 150px; height: 150px; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 60px;">👤</span>
                        </div>
                    @endif
                    <h5>{{ auth()->user()->name }}</h5>
                    <p class="text-muted">{{ auth()->user()->email }}</p>
                    <a href="/profile/edit" class="btn btn-sm btn-primary">Edit Profile</a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h6>Wallet Balance</h6>
                    <h3 class="text-success">৳{{ number_format($wallet->balance, 2) }}</h3>
                    <a href="/wallet" class="btn btn-sm btn-outline-primary w-100">View Wallet</a>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Profile Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Phone:</strong> {{ auth()->user()->phone ?? 'Not set' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Game ID:</strong> {{ auth()->user()->game_id ?? 'Not set' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5>My Tournaments</h5>
                    @forelse($tournaments as $tournament)
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <h6>{{ $tournament->name }}</h6>
                                <small class="text-muted">{{ $tournament->game }} - Status: {{ ucfirst($tournament->status) }}</small>
                            </div>
                            <a href="/tournaments/{{ $tournament->id }}" class="btn btn-sm btn-outline-primary">View</a>
                        </div>
                    @empty
                        <p class="text-muted">You haven't joined any tournaments yet.</p>
                    @endforelse
                    {{ $tournaments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
