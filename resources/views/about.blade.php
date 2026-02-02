@extends('layout')

@section('title', 'About Us')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <h1 class="mb-4">About Tournament Platform</h1>
            
            <section class="mb-5">
                <h3>Our Mission</h3>
                <p>To provide gamers with a fair, transparent, and secure platform to compete in tournaments, win prizes, and connect with the gaming community.</p>
            </section>
            
            <section class="mb-5">
                <h3>What We Offer</h3>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <strong>Competitive Tournaments</strong> - Various tournaments for different games and skill levels
                    </li>
                    <li class="list-group-item">
                        <strong>Fair Play</strong> - Anti-cheat systems and verified results
                    </li>
                    <li class="list-group-item">
                        <strong>Secure Payments</strong> - Safe wallet system and multiple payment methods
                    </li>
                    <li class="list-group-item">
                        <strong>Prize Pools</strong> - Exciting prizes for winners
                    </li>
                    <li class="list-group-item">
                        <strong>Leaderboards</strong> - Track your progress and ranking
                    </li>
                </ul>
            </section>
            
            <section class="mb-5">
                <h3>Our Team</h3>
                <p>We are a dedicated team of gaming enthusiasts and developers committed to creating the best tournament platform for South Asian gamers.</p>
            </section>
            
            <section>
                <h3>Contact Us</h3>
                <p>Questions? Reach out at support@tournament-platform.com</p>
            </section>
        </div>
    </div>
</div>
@endsection
