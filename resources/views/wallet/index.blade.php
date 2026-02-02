@extends('layout')

@section('title', 'Wallet')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Current Balance</h5>
                    <h2 class="text-success">৳{{ number_format($wallet->balance, 2) }}</h2>
                    <a href="/wallet/add-money" class="btn btn-primary w-100 mt-3">Add Money</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Transaction History</h5>
                </div>
                <div class="card-body">
                    @if($transactions->count() > 0)
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->created_at->format('M d, Y H:i') }}</td>
                                        <td>
                                            <span class="badge {{ $transaction->type === 'credit' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($transaction->type) }}
                                            </span>
                                        </td>
                                        <td>{{ $transaction->description }}</td>
                                        <td class="{{ $transaction->type === 'credit' ? 'text-success' : 'text-danger' }}">
                                            {{ $transaction->type === 'credit' ? '+' : '-' }}৳{{ number_format($transaction->amount, 2) }}
                                        </td>
                                        <td><span class="badge bg-secondary">Completed</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        @if($transactions->hasPages())
                            <div class="mt-4">
                                {{ $transactions->links() }}
                            </div>
                        @endif
                    @else
                        <p class="text-center text-muted py-4">No transactions yet</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
