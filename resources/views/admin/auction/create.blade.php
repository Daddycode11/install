@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Create Auction</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.auction.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>Starting Price</label>
                <input type="number" step="0.01" name="starting_price" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Start Time</label>
                <input type="datetime-local" name="start_time" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>End Time</label>
                <input type="datetime-local" name="end_time" class="form-control" required>
            </div>

            <button class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
@endsection
