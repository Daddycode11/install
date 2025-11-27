@extends('admin.layout.app')

@section('content')
<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">E-Wallet Dashboard</h3>
    </div>

    {{-- CURRENT BALANCE --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-1">Current Wallet Balance</h5>
                <p class="text-muted mb-0">User: {{ auth()->user()->name }}</p>
            </div>
            <h3 class="text-success fw-bold mb-0">
                ₱{{ number_format($ewallet->balance ?? 0, 2) }}
            </h3>
        </div>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- TOP-UP FORM --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <strong>Top-Up Wallet</strong>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.ewallet.topup.submit') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Amount (PHP)</label>
                        <input type="number" step="0.01" class="form-control" name="amount" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-control">
                            <option value="GCash">GCash</option>
                            <option value="PayMaya">PayMaya</option>
                            <option value="Cash">Cash</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Note (optional)</label>
                        <input type="text" name="note" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary px-4">Submit Top-Up</button>
            </form>
        </div>
    </div>

    {{-- TRANSACTION HISTORY --}}
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>Transaction History</strong>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Note</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge 
                                    {{ $t->type == 'topup' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($t->type) }}
                                </span>
                            </td>
                            <td>₱{{ number_format($t->amount, 2) }}</td>
                            <td>{{ $t->payment_method ?? 'N/A' }}</td>
                            <td>{{ $t->note ?? '-' }}</td>
                            <td>{{ $t->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No transactions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination if using paginate() --}}
            @if(method_exists($transactions, 'links'))
                <div class="mt-3">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
