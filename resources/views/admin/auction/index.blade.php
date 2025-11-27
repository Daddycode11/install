@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h4>Auctions</h4>
        @hasPermission('admin.auction.create')
            <a href="{{ route('admin.auction.create') }}" class="btn btn-primary">Add Auction</a>
        @endhasPermission
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Start Price</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Status</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($auctions as $auction)
                <tr>
                    <td>{{ $auction->title }}</td>
                    <td>{{ $auction->starting_price }}</td>
                    <td>{{ $auction->start_time }}</td>
                    <td>{{ $auction->end_time }}</td>
                    <td>{{ ucfirst($auction->status) }}</td>
                    <td>
                        @hasPermission('admin.auction.edit')
                            <a href="{{ route('admin.auction.edit', $auction->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        @endhasPermission

                        @hasPermission('admin.auction.delete')
                            <form action="{{ route('admin.auction.delete', $auction->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this auction?')">Delete</button>
                            </form>
                        @endhasPermission
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $auctions->links() }}
    </div>
</div>
@endsection
