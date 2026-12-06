<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Reservation;

class ReservationController extends Controller
{
      public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'phone' => 'required',
        'email' => 'required|email',
        'guests' => 'required',
        'date' => 'required|date',
        'time' => 'required',
    ]);

    Reservation::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'email' => $request->email,
        'guests' => $request->guests,
        'date' => $request->date,
        'time' => $request->time,
        'special_requests' => $request->special_requests,
    ]);

    return redirect()->back()->with('success', 'Reservation submitted successfully!');
}

}

