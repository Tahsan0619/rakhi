@extends('layout')

@section('title', 'How It Works')

@section('content')
<div class="container py-5">
    <h1 class="mb-5 text-center">How It Works</h1>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">
                    <div class="display-1 text-primary mb-3">1</div>
                    <h5 class="card-title">Create an Account</h5>
                    <p class="card-text">Sign up with your email and create a secure password. Your account is your gateway to gaming tournaments.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">
                    <div class="display-1 text-primary mb-3">2</div>
                    <h5 class="card-title">Add Money</h5>
                    <p class="card-text">Add funds to your wallet using bKash, Nagad, or Rocket. Pay the tournament entry fees with ease.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">
                    <div class="display-1 text-primary mb-3">3</div>
                    <h5 class="card-title">Join Tournaments</h5>
                    <p class="card-text">Browse available tournaments and join the ones that interest you. Entry fees will be deducted from your wallet.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">
                    <div class="display-1 text-primary mb-3">4</div>
                    <h5 class="card-title">Play & Compete</h5>
                    <p class="card-text">Join matches at scheduled times. Get room IDs and passwords to enter game rooms. Compete fairly!</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">
                    <div class="display-1 text-primary mb-3">5</div>
                    <h5 class="card-title">Results & Prizes</h5>
                    <p class="card-text">Match results are verified and added to leaderboards. Winners receive prize money in their wallet.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">
                    <div class="display-1 text-primary mb-3">6</div>
                    <h5 class="card-title">Withdraw Earnings</h5>
                    <p class="card-text">Withdraw your winnings anytime to your bKash/Nagad/Rocket account. No hidden fees!</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="alert alert-success">
                <h5>Ready to Start?</h5>
                <p>Join thousands of gamers competing in tournaments every day. <a href="/register" class="alert-link">Register now</a> to begin your journey!</p>
            </div>
        </div>
    </div>
</div>
@endsection
