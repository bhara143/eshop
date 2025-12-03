<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RazorpayController extends Controller
{
    public function index()
    {
         return view('frontend.razorpay');
    }

    public function payment(Request $request)
    {
        $amount = $request->input('amount');
        echo $amount;
    }
}
