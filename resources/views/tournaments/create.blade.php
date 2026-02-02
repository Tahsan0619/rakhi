@extends('layout')

@section('title', 'Create Tournament')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Create New Tournament</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="/tournaments">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Tournament Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="game" class="form-label">Game</label>
                            <select class="form-select @error('game') is-invalid @enderror" id="game" name="game" required>
                                <option value="">Select a game</option>
                                <option value="PUBG">PUBG Mobile</option>
                                <option value="Free Fire">Free Fire</option>
                                <option value="Mobile Legends">Mobile Legends</option>
                                <option value="VALORANT">VALORANT</option>
                                <option value="Dota 2">Dota 2</option>
                                <option value="CS2">Counter-Strike 2</option>
                            </select>
                            @error('game')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="entry_fee" class="form-label">Entry Fee (৳)</label>
                                    <input type="number" class="form-control @error('entry_fee') is-invalid @enderror" 
                                           id="entry_fee" name="entry_fee" value="{{ old('entry_fee') }}" step="100" min="0" required>
                                    @error('entry_fee')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="prize_pool" class="form-label">Prize Pool (৳)</label>
                                    <input type="number" class="form-control @error('prize_pool') is-invalid @enderror" 
                                           id="prize_pool" name="prize_pool" value="{{ old('prize_pool') }}" step="100" min="0" required>
                                    @error('prize_pool')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="max_slots" class="form-label">Maximum Slots</label>
                                    <input type="number" class="form-control @error('max_slots') is-invalid @enderror" 
                                           id="max_slots" name="max_slots" value="{{ old('max_slots') }}" min="2" required>
                                    @error('max_slots')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">Start Date & Time</label>
                                    <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror" 
                                           id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="rules" class="form-label">Tournament Rules</label>
                            <textarea class="form-control @error('rules') is-invalid @enderror" 
                                      id="rules" name="rules" rows="5" placeholder="Enter tournament rules...">{{ old('rules') }}</textarea>
                            @error('rules')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-end">
                            <a href="/tournaments" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Create Tournament</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
