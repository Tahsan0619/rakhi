@extends('layout')

@section('title', 'Create Match')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Create Match - {{ $tournament->name }}</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="/admin/matches">
                        @csrf
                        
                        <input type="hidden" name="tournament_id" value="{{ $tournament->id }}">
                        
                        <div class="mb-3">
                            <label for="room_id" class="form-label">Room ID</label>
                            <input type="text" class="form-control @error('room_id') is-invalid @enderror" 
                                   id="room_id" name="room_id" value="{{ old('room_id') }}" 
                                   placeholder="e.g., ROOM123456" required>
                            @error('room_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="room_password" class="form-label">Room Password</label>
                            <input type="text" class="form-control @error('room_password') is-invalid @enderror" 
                                   id="room_password" name="room_password" value="{{ old('room_password') }}" 
                                   placeholder="e.g., pass1234" required>
                            @error('room_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="scheduled_time" class="form-label">Scheduled Date & Time</label>
                            <input type="datetime-local" class="form-control @error('scheduled_time') is-invalid @enderror" 
                                   id="scheduled_time" name="scheduled_time" value="{{ old('scheduled_time') }}" required>
                            @error('scheduled_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="alert alert-info">
                            <strong>Note:</strong> Players registered in this tournament will be automatically notified about this match.
                        </div>
                        
                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-end">
                            <a href="/tournaments/{{ $tournament->id }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Create Match</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
