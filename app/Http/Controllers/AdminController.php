<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\contact;
use App\Models\Order;
 use App\Models\Reservation;

class AdminController extends Controller
{
  
public function index()
{
    $orders = Order::count();
    $contacts = Contact::count();
    $reservations = Reservation::count(); 

    return view('admin.index', compact('orders', 'contacts','reservations'));
}
     
}
