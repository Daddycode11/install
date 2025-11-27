@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Create New Raffle</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.raffle.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="prize" class="form-label">Prize</label>
            <input type="text" name="prize" class="form-control" value="{{ old('prize') }}" required>
        </div>

        <div class="mb-3">
            <label for="ticket_price" class="form-label">Ticket Price</label>
            <input type="number" name="ticket_price" class="form-control" value="{{ old('ticket_price') }}" step="0.01" required>
        </div>

        <div class="mb-3">
            <label for="max_tickets" class="form-label">Max Tickets</label>
            <input type="number" name="max_tickets" class="form-control" value="{{ old('max_tickets') }}" required>
        </div>
        
        <div class="mb-3">
            <label for="winners_count" class="form-label">Winners Count</label>
            <input type="number" name="winners_count" class="form-control" value="{{ old('winners_count') }}" required>
        </div>

        <div class="mb-3">
            <label for="draw_date" class="form-label">Draw Date</label>
            <input type="date" name="draw_date" class="form-control" value="{{ old('draw_date') }}" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Raffle Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">Create Raffle</button>
        <a href="{{ route('admin.raffle.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
