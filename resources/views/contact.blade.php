@extends('layout')

@section('title', 'Contact Us')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <h1 class="mb-4">Contact Us</h1>
            
            <p class="lead mb-4">Have questions or feedback? We'd love to hear from you!</p>
            
            <div class="row mb-5">
                <div class="col-md-6">
                    <h5>Email</h5>
                    <p><a href="mailto:support@tournament-platform.com">support@tournament-platform.com</a></p>
                </div>
                <div class="col-md-6">
                    <h5>Phone</h5>
                    <p><a href="tel:+8801234567890">+880 1234 567 890</a></p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Send us a Message</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
            
            <div class="mt-5 p-4 bg-light rounded">
                <h5>Response Time</h5>
                <p>We typically respond to all inquiries within 24 hours during business days (Monday-Friday, 9 AM - 6 PM).</p>
            </div>
        </div>
    </div>
</div>
@endsection
