@extends('admin.layout.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Wallet Withdrawal Requests</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Payout Method</th>
                        <th>Requested At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($withdrawals as $w)
                        <tr>
                            <td>{{ $w->wallet->user->name ?? 'N/A' }}</td>
                            <td>₱ {{ number_format($w->amount,2) }}</td>
                            <td>{{ json_decode($w->meta)->payout_method ?? 'N/A' }}</td>
                            <td>{{ $w->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <form action="{{ route('admin.wallet-withdrawals.approve', $w->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>

                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $w->id }}">Reject</button>

                                <!-- Reject Modal -->
                                <div class="modal fade" id="rejectModal{{ $w->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('admin.wallet-withdrawals.reject', $w->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Reject Withdrawal</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <label>Reason</label>
                                                    <input type="text" name="reason" class="form-control" required>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-danger">Reject</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No pending withdrawals</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
