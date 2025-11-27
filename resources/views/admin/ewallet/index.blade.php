@extends('layouts.app')

@section('content')
<div class="container">
    <h1>E-Wallets</h1>
    <a href="{{ route('admin.ewallet.create') }}" class="btn btn-primary mb-3">Create New Wallet</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User</th>
                <th>Balance</th>
                <th>Currency</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($wallets as $wallet)
                <tr>
                    <td>{{ $wallet->user->name ?? 'N/A' }}</td>
                    <td>{{ number_format($wallet->balance, 2) }}</td>
                    <td>{{ $wallet->currency }}</td>
                    <td>
                        <a href="{{ route('admin.ewallet.edit', $wallet->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <a href="{{ route('admin.ewallet.transactions', $wallet->id) }}" class="btn btn-sm btn-info">Transactions</a>
                        <form action="{{ route('admin.ewallet.destroy', $wallet->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $wallets->links() }}
</div>
@endsection
