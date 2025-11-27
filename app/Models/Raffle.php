<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Raffle extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'prize_amount',
        'winners_count',
        'is_active',
        'end_date',
        'image',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'end_date' => 'datetime',
        'prize_amount' => 'decimal:2',
    ];

    public function winners()
    {
        return $this->hasMany(RaffleWinner::class);
    }
}