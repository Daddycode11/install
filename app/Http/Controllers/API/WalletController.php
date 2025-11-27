<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function getWallet() {}
    public function cashInRequest(Request $request) {}
    public function cashInCallback(Request $request) {}
    public function cashOutRequest(Request $request) {}
    public function payOrder(Request $request) {}
    public function transactions() {}
    public function transfer(Request $request) {}
}
