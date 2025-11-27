@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Raffle Events</h1>
    <a href="{{ route('admin.raffle.create') }}" class="btn btn-primary mb-3">Create New Raffle</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Prize</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($raffles as $raffle)
            <tr>
                <td>{{ $raffle->id }}</td>
                <td>{{ $raffle->title }}</td>
                <td>{{ $raffle->description }}</td>
                <td>{{ $raffle->prize }}</td>
                <td>
                    @if($raffle->image)
                        <img src="{{ asset('storage/'.$raffle->image) }}" alt="{{ $raffle->title }}" width="80">
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.raffle.edit', $raffle->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.raffle.destroy', $raffle->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this raffle?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">No raffles found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
