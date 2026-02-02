@extends('layout')

@section('title', 'Privacy Policy')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Privacy Policy</h1>
    
    <div class="card">
        <div class="card-body">
            <p class="text-muted">Last Updated: February 2026</p>
            
            <h4 class="mt-4">1. Information We Collect</h4>
            <p>We collect information you provide during registration, including:</p>
            <ul>
                <li>Name and email address</li>
                <li>Phone number (optional)</li>
                <li>Payment information</li>
                <li>Game profile information</li>
                <li>Profile picture and personal details</li>
            </ul>
            
            <h4 class="mt-4">2. How We Use Your Information</h4>
            <p>Your information is used to:</p>
            <ul>
                <li>Create and manage your account</li>
                <li>Process payments and withdrawals</li>
                <li>Manage tournament participation</li>
                <li>Send notifications about tournaments and results</li>
                <li>Improve our services</li>
                <li>Prevent fraud and cheating</li>
            </ul>
            
            <h4 class="mt-4">3. Data Security</h4>
            <p>We implement industry-standard security measures to protect your data. However, no method of transmission over the internet is 100% secure.</p>
            
            <h4 class="mt-4">4. Third-Party Services</h4>
            <p>We use third-party payment processors (bKash, Nagad, Rocket) to handle payments. Please review their privacy policies separately.</p>
            
            <h4 class="mt-4">5. Cookies</h4>
            <p>We use cookies to enhance your experience. You can control cookie settings in your browser.</p>
            
            <h4 class="mt-4">6. Data Retention</h4>
            <p>We retain your data for as long as your account is active. You can request data deletion anytime.</p>
            
            <h4 class="mt-4">7. Your Rights</h4>
            <p>You have the right to:</p>
            <ul>
                <li>Access your personal data</li>
                <li>Correct inaccurate information</li>
                <li>Request deletion of your data</li>
                <li>Export your data</li>
            </ul>
            
            <h4 class="mt-4">8. Contact Us</h4>
            <p>For privacy concerns, contact <a href="mailto:privacy@tournament-platform.com">privacy@tournament-platform.com</a></p>
            
            <h4 class="mt-4">9. Changes to Privacy Policy</h4>
            <p>We may update this policy. We will notify you of significant changes via email.</p>
        </div>
    </div>
</div>
@endsection
