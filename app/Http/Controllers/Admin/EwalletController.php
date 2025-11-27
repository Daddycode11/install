<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class EwalletController extends Controller
{
    /**
     * Apply permission middleware in the constructor
     */
    public function __construct()
    {
        $this->middleware('permission:admin.ewallet.index')->only(['index']);
        $this->middleware('permission:admin.ewallet.create')->only(['create', 'store']);
        $this->middleware('permission:admin.ewallet.edit')->only(['edit', 'update']);
        $this->middleware('permission:admin.ewallet.delete')->only(['destroy']);
    }

    /**
     * Display a listing of wallets
     */
    public function index()
    {
        $wallets = Wallet::with('user')->paginate(15); // adjust pagination
        return view('admin.ewallet.index', compact('wallets'));
    }

    /**
     * Show the form for creating a new wallet
     */
    public function create()
    {
        return view('admin.ewallet.create');
    }

    /**
     * Store a newly created wallet
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'balance' => 'required|numeric|min:0',
        ]);

        Wallet::create([
            'user_id' => $request->user_id,
            'balance' => $request->balance,
        ]);

        return redirect()->route('admin.ewallet.index')
                         ->with('success', 'Wallet created successfully.');
    }

    /**
     * Show the form for editing a wallet
     */
    public function edit(Wallet $ewallet)
    {
        return view('admin.ewallet.edit', compact('ewallet'));
    }

    /**
     * Update the specified wallet
     */
    public function update(Request $request, Wallet $ewallet)
    {
        $request->validate([
            'balance' => 'required|numeric|min:0',
        ]);

        $ewallet->update([
            'balance' => $request->balance,
        ]);

        return redirect()->route('admin.ewallet.index')
                         ->with('success', 'Wallet updated successfully.');
    }

    /**
     * Remove the specified wallet
     */
    public function destroy(Wallet $ewallet)
    {
        $ewallet->delete();

        return redirect()->route('admin.ewallet.index')
                         ->with('success', 'Wallet deleted successfully.');
    }

    /**
     * View wallet transactions
     */
    public function transactions(Wallet $ewallet)
    {
        $transactions = WalletTransaction::where('wallet_id', $ewallet->id)
                                         ->orderBy('created_at', 'desc')
                                         ->paginate(20);

        return view('admin.ewallet.transactions', compact('ewallet', 'transactions'));
    }
}
