<?php

namespace App\Http\Controllers\API;


use App\Http\Controllers\Controller;
use App\Http\Resources\RaffleResource;
use App\Models\Raffle;
use Illuminate\Support\Facades\Cache;

class RaffleController extends Controller
{
   public function index()
    {
        $raffles = Cache::rememberForever('raffles', function () {
            return Raffle::all();
        });

        return $this->json('all raffles', [
            'raffles' => RaffleResource::collection($raffles),
        ]);
    }
}
