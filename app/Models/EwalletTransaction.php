<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EwalletTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'ewallet_id',
        'type',
        'amount',
        'status',
        'payment_method',
        'note',
    ];

    // Relationship: Transaction belongs to an ewallet
    public function ewallet()
    {
        return $this->belongsTo(Ewallet::class);
    }
}

