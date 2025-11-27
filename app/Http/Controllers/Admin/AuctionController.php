<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use Illuminate\Http\Request;

class AuctionController extends Controller
{
    public function index()
    {
        $auctions = Auction::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.auction.index', compact('auctions'));
    }

    public function create()
    {
        return view('admin.auction.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'starting_price' => 'required|numeric|min:0',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        Auction::create([
            'title' => $request->title,
            'description' => $request->description,
            'starting_price' => $request->starting_price,
            'current_price' => $request->starting_price,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'pending',
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('admin.auction.index')->with('success', 'Auction created successfully.');
    }

    public function edit($id)
    {
        $auction = Auction::findOrFail($id);
        return view('admin.auction.edit', compact('auction'));
    }

    public function update(Request $request, $id)
    {
        $auction = Auction::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'starting_price' => 'required|numeric|min:0',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        $auction->update([
            'title' => $request->title,
            'description' => $request->description,
            'starting_price' => $request->starting_price,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()->route('admin.auction.index')->with('success', 'Auction updated successfully.');
    }

    public function destroy($id)
    {
        Auction::destroy($id);
        return redirect()->route('admin.auction.index')->with('success', 'Auction deleted.');
    }
}
