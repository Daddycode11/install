<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ewallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'currency',
    ];

    // Relationship: An ewallet belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: An ewallet has many transactions
    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    // Helper function: top-up wallet
    public function topUp($amount, $paymentMethod = null, $note = null)
    {
        $this->balance += $amount;
        $this->save();

        return $this->transactions()->create([
            'type' => 'topup',
            'amount' => $amount,
            'status' => 'completed',
            'payment_method' => $paymentMethod,
            'note' => $note,
        ]);
    }

    // Helper function: withdraw from wallet
    public function withdraw($amount, $note = null)
    {
        if ($amount > $this->balance) {
            throw new \Exception('Insufficient balance.');
        }

        $this->balance -= $amount;
        $this->save();

        return $this->transactions()->create([
            'type' => 'withdrawal',
            'amount' => $amount,
            'status' => 'pending',
            'note' => $note,
        ]);
    }
}
