@extends('layout')

@section('title', 'Add Money to Wallet')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Add Money to Wallet</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-4">Select Payment Method</h5>
                            
                            <div class="payment-method mb-3">
                                <input type="radio" id="bkash" name="payment_method" value="bkash" checked class="form-check-input">
                                <label for="bkash" class="form-check-label ms-2 w-100 p-3 border rounded">
                                    <strong>bKash</strong>
                                    <small class="d-block text-muted">Fast and secure payment</small>
                                </label>
                            </div>
                            
                            <div class="payment-method mb-3">
                                <input type="radio" id="nagad" name="payment_method" value="nagad" class="form-check-input">
                                <label for="nagad" class="form-check-label ms-2 w-100 p-3 border rounded">
                                    <strong>Nagad</strong>
                                    <small class="d-block text-muted">Send money instantly</small>
                                </label>
                            </div>
                            
                            <div class="payment-method mb-3">
                                <input type="radio" id="rocket" name="payment_method" value="rocket" class="form-check-input">
                                <label for="rocket" class="form-check-label ms-2 w-100 p-3 border rounded">
                                    <strong>Rocket</strong>
                                    <small class="d-block text-muted">Bank transfer service</small>
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <form id="addMoneyForm">
                                <div class="mb-3">
                                    <label for="amount" class="form-label">Amount (৳)</label>
                                    <input type="number" class="form-control" id="amount" name="amount" 
                                           min="100" step="100" placeholder="Minimum ৳100" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="transaction_id" class="form-label">Transaction ID / Phone</label>
                                    <input type="text" class="form-control" id="transaction_id" name="transaction_id" 
                                           placeholder="Enter your bKash/Nagad/Rocket phone" required>
                                </div>
                                
                                <div class="alert alert-info" id="paymentInfo">
                                    <strong>Instructions:</strong>
                                    <ol class="mb-0">
                                        <li>Send money to our bKash/Nagad/Rocket account</li>
                                        <li>Enter your transaction ID above</li>
                                        <li>Submit and wait for confirmation</li>
                                    </ol>
                                </div>
                                
                                <button type="submit" class="btn btn-success w-100">Proceed to Payment</button>
                            </form>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="alert alert-warning">
                        <h6>Payment Processing Time</h6>
                        <p class="mb-0">Most payments are processed within 5-10 minutes. For manual payments, it may take up to 24 hours.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('addMoneyForm').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Payment gateway integration coming soon!');
});
</script>
@endsection
