@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Auction</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.auction.update', $auction->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" value="{{ $auction->title }}" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control">{{ $auction->description }}</textarea>
            </div>

            <div class="mb-3">
                <label>Starting Price</label>
                <input type="number" step="0.01" name="starting_price" class="form-control" value="{{ $auction->starting_price }}" required>
            </div>

            <div class="mb-3">
                <label>Start Time</label>
                <input type="datetime-local" name="start_time" class="form-control" value="{{ $auction->start_time }}" required>
            </div>

            <div class="mb-3">
                <label>End Time</label>
                <input type="datetime-local" name="end_time" class="form-control" value="{{ $auction->end_time }}" required>
            </div>

            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection
