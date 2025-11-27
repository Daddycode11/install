<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WalletTransaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class WalletWithdrawalController extends Controller
{
    /**
     * Show all pending withdrawals
     */
    public function index()
    {
        $withdrawals = WalletTransaction::where('type', 'cash_out')
            ->where('status', 'pending')
            ->with('wallet.user') // assuming Wallet model has user relation
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('admin.wallet_withdrawals.index', compact('withdrawals'));
    }

    /**
     * Approve a withdrawal
     */
    public function approve($id)
    {
        $transaction = WalletTransaction::findOrFail($id);
        if ($transaction->status !== 'pending' || $transaction->type !== 'cash_out') {
            return redirect()->back()->with('error', 'Invalid transaction');
        }

        DB::transaction(function() use ($transaction) {
            $wallet = Wallet::find($transaction->wallet_id);
            $wallet->balance -= $transaction->amount;
            $wallet->save();

            $transaction->status = 'completed';
            $transaction->save();
        });

        return redirect()->back()->with('success', 'Withdrawal approved successfully');
    }

    /**
     * Reject a withdrawal
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:255'
        ]);

        $transaction = WalletTransaction::findOrFail($id);
        if ($transaction->status !== 'pending' || $transaction->type !== 'cash_out') {
            return redirect()->back()->with('error', 'Invalid transaction');
        }

        $transaction->status = 'failed';
        $transaction->meta = json_encode(['rejected_reason' => $request->reason]);
        $transaction->save();

        return redirect()->back()->with('success', 'Withdrawal rejected successfully');
    }
}
