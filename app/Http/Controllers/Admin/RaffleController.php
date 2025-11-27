<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Raffle;
use Illuminate\Support\Facades\Storage;

class RaffleController extends Controller
{
    /**
     * Display a listing of the raffles.
     */
    public function index()
    {
        $raffles = Raffle::orderBy('draw_date', 'desc')->get();
        return view('admin.raffle.index', compact('raffles'));
    }

    /**
     * Show the form for creating a new raffle.
     */
    public function create()
    {
        return view('admin.raffle.create');
    }

    /**
     * Store a newly created raffle in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prize' => 'nullable|string|max:255',
            'prize_amount' => 'nullable|numeric|min:0',
            'ticket_price' => 'required|numeric|min:0',
            'max_tickets' => 'required|integer|min:1',
            'winners_count' => 'required|integer|min:1',
            'draw_date' => 'required|date|after_or_equal:today',
            'image' => 'nullable|image|max:2048', // 2MB max
        ]);

        $raffle = new Raffle();
        $raffle->title = $request->title;
        $raffle->description = $request->description;
        $raffle->prize = $request->prize;
        $raffle->prize_amount = $request->prize_amount ?? 0;
        $raffle->ticket_price = $request->ticket_price;
        $raffle->max_tickets = $request->max_tickets;
        $raffle->winners_count = $request->winners_count;
        $raffle->draw_date = $request->draw_date;

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('raffles', 'public');
            $raffle->image = $path;
        }

        $raffle->save();

        return redirect()->route('admin.raffle.index')->with('success', 'Raffle created successfully.');
    }

    /**
     * Show the form for editing the specified raffle.
     */
    public function edit(Raffle $raffle)
    {
        return view('admin.raffle.edit', compact('raffle'));
    }

    /**
     * Update the specified raffle in storage.
     */
    public function update(Request $request, Raffle $raffle)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prize' => 'nullable|string|max:255',
            'prize_amount' => 'nullable|numeric|min:0',
            'ticket_price' => 'required|numeric|min:0',
            'max_tickets' => 'required|integer|min:1',
            'winners_count' => 'required|integer|min:1',
            'draw_date' => 'required|date|after_or_equal:today',
            'image' => 'nullable|image|max:2048', // 2MB max
        ]);

        $raffle->title = $request->title;
        $raffle->description = $request->description;
        $raffle->prize = $request->prize;
        $raffle->prize_amount = $request->prize_amount ?? 0;
        $raffle->ticket_price = $request->ticket_price;
        $raffle->max_tickets = $request->max_tickets;
        $raffle->winners_count = $request->winners_count;
        $raffle->draw_date = $request->draw_date;

        // Handle image upload (replace old image if exists)
        if ($request->hasFile('image')) {
            if ($raffle->image && Storage::disk('public')->exists($raffle->image)) {
                Storage::disk('public')->delete($raffle->image);
            }
            $path = $request->file('image')->store('raffles', 'public');
            $raffle->image = $path;
        }

        $raffle->save();

        return redirect()->route('admin.raffle.index')->with('success', 'Raffle updated successfully.');
    }

    /**
     * Remove the specified raffle from storage.
     */
    public function destroy(Raffle $raffle)
    {
        // Delete image from storage if exists
        if ($raffle->image && Storage::disk('public')->exists($raffle->image)) {
            Storage::disk('public')->delete($raffle->image);
        }

        $raffle->delete();

        return redirect()->route('admin.raffle.index')->with('success', 'Raffle deleted successfully.');
    }
}
