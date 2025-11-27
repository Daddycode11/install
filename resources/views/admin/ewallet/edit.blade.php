@extends('ayouts.app')

@section('content')
<div class="container">
    <h1>Edit Wallet</h1>
    <a href="{{ route('admin.ewallet.index') }}" class="btn btn-secondary mb-3">Back</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.ewallet.update', $ewallet->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">User</label>
            <input type="text" class="form-control" value="{{ $ewallet->user->name ?? 'N/A' }}" disabled>
        </div>

        <div class="mb-3">
            <label for="balance" class="form-label">Balance</label>
            <input type="number" step="0.01" name="balance" class="form-control" value="{{ $ewallet->balance }}" required>
        </div>

        <div class="mb-3">
            <label for="currency" class="form-label">Currency</label>
            <input type="text" name="currency" class="form-control" value="{{ $ewallet->currency }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update Wallet</button>
    </form>
</div>
@endsection
