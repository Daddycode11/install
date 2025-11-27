@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Transactions for {{ $ewallet->user->name ?? 'N/A' }}</h1>
    <a href="{{ route('admin.ewallet.index') }}" class="btn btn-secondary mb-3">Back</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Type</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Payment Method</th>
                <th>Note</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $tx)
                <tr>
                    <td>{{ ucfirst($tx->type) }}</td>
                    <td>{{ number_format($tx->amount, 2) }}</td>
                    <td>{{ ucfirst($tx->status) }}</td>
                    <td>{{ $tx->payment_method ?? '-' }}</td>
                    <td>{{ $tx->note ?? '-' }}</td>
                    <td>{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $transactions->links() }}
</div>
@endsection
