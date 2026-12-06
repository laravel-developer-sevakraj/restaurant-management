<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\order;
class orderController extends Controller
{
    public function order(){
        return view('order');
    }
     public function store(Request $request)
    {
        order::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'product' => $request->product,
            'quantity' => $request->quantity,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Order successfully placed!');
    }

}
