@extends('layout')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1>Admin Dashboard</h1>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <p class="display-4">{{ \App\Models\User::count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Active Tournaments</h5>
                    <p class="display-4">{{ \App\Models\Tournament::where('status', 'ongoing')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Matches</h5>
                    <p class="display-4">{{ \App\Models\Match::count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Wallets</h5>
                    <p class="display-4">{{ \App\Models\Wallet::sum('balance') }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Actions -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="/admin/tournaments/create" class="btn btn-primary me-2">Create Tournament</a>
                    <button class="btn btn-secondary me-2">Manage Users</button>
                    <button class="btn btn-info me-2">View Transactions</button>
                    <button class="btn btn-warning">Review Disputes</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Tournaments -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Tournaments</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tournament Name</th>
                                <th>Game</th>
                                <th>Status</th>
                                <th>Players</th>
                                <th>Prize Pool</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Tournament::latest()->take(5)->get() as $tournament)
                                <tr>
                                    <td>{{ $tournament->name }}</td>
                                    <td>{{ $tournament->game }}</td>
                                    <td><span class="badge bg-info">{{ $tournament->status ?? 'upcoming' }}</span></td>
                                    <td>{{ $tournament->registered_count }} / {{ $tournament->max_slots }}</td>
                                    <td>৳{{ $tournament->prize_pool }}</td>
                                    <td>
                                        <a href="/tournaments/{{ $tournament->id }}" class="btn btn-sm btn-info">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No tournaments yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
