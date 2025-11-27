<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    /**
     * Get user wallet balance
     */
    public function balance(Request $request)
    {
        $wallet = Wallet::firstOrCreate([
            'user_id' => $request->user()->id
        ]);

        return response()->json([
            'success' => true,
            'balance' => $wallet->balance
        ]);
    }


    /**
     * Cash-In / Top-Up
     */
    public function cashIn(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10'
        ]);

        $wallet = Wallet::firstOrCreate([
            'user_id' => $request->user()->id
        ]);

        // 1. Create pending transaction
        $transaction = WalletTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => 'cash_in',
            'amount' => $request->amount,
            'status' => 'pending',
            'reference_no' => 'TOPUP-' . Str::upper(Str::random(8))
        ]);

        // Here you redirect to GCash / PayMongo
        return response()->json([
            'success' => true,
            'message' => 'Top-up created. Redirect user to payment gateway.',
            'transaction' => $transaction
        ]);
    }


    /**
     * GCash / PayMongo webhook callback
     * Mark top-up completed and update wallet balance
     */
    public function confirmCashIn(Request $request)
    {
        $transaction = WalletTransaction::where('reference_no', $request->reference_no)->first();

        if (!$transaction || $transaction->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Invalid transaction']);
        }

        DB::transaction(function () use ($transaction) {
            $transaction->status = 'completed';
            $transaction->save();

            // Add to wallet
            $wallet = Wallet::find($transaction->wallet_id);
            $wallet->balance += $transaction->amount;
            $wallet->save();
        });

        return response()->json(['success' => true, 'message' => 'Top-up completed']);
    }


    /**
     * Cash-Out / Withdrawal
     */
    public function cashOut(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:50'
        ]);

        $wallet = Wallet::where('user_id', $request->user()->id)->first();

        if ($wallet->balance < $request->amount) {
            return response()->json(['success' => false, 'message' => 'Insufficient balance']);
        }

        // Create pending withdrawal
        $transaction = WalletTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => 'cash_out',
            'amount' => $request->amount,
            'status' => 'pending',
            'reference_no' => 'WD-' . Str::upper(Str::random(8)),
            'meta' => json_encode([
                'payout_method' => $request->payout_method ?? "GCash",
                'account_number' => $request->account_number
            ])
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Withdrawal request created. Awaiting admin approval.',
            'transaction' => $transaction
        ]);
    }


    /**
     * Admin Approves Withdrawal
     */
    public function approveCashOut($id)
    {
        $transaction = WalletTransaction::find($id);
        if (!$transaction || $transaction->type !== 'cash_out') {
            return response()->json(['success' => false, 'message' => 'Invalid transaction']);
        }

        $wallet = Wallet::find($transaction->wallet_id);

        if ($wallet->balance < $transaction->amount) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance']);
        }

        DB::transaction(function () use ($transaction, $wallet) {
            $wallet->balance -= $transaction->amount;
            $wallet->save();

            $transaction->status = 'completed';
            $transaction->save();
        });

        return response()->json(['success' => true, 'message' => 'Withdrawal approved']);
    }


    /**
     * Pay using wallet (e.g., for orders)
     */
    public function pay(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'order_id' => 'required'
        ]);

        $wallet = Wallet::where('user_id', $request->user()->id)->first();

        if ($wallet->balance < $request->amount) {
            return response()->json(['success' => false, 'message' => 'Insufficient balance']);
        }

        DB::transaction(function () use ($wallet, $request) {
            // Deduct balance
            $wallet->balance -= $request->amount;
            $wallet->save();

            // Save payment transaction
            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'payment',
                'amount' => $request->amount,
                'status' => 'completed',
                'reference_no' => 'PAY-' . Str::upper(Str::random(8)),
                'meta' => json_encode(['order_id' => $request->order_id])
            ]);
        });

        return response()->json(['success' => true, 'message' => 'Payment successful']);
    }


    /**
     * Transaction history
     */
    public function history(Request $request)
    {
        $wallet = Wallet::where('user_id', $request->user()->id)->first();

        $transactions = WalletTransaction::where('wallet_id', $wallet->id)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json([
            'success' => true,
            'transactions' => $transactions
        ]);
    }
}

