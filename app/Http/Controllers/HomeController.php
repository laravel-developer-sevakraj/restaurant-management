<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
class HomeController extends Controller
{
   public function menu(){
      return view ('menu');
    }
    public function index(){
        return view ('index');
    }
    public function about(){
        return view ('about');
    }
     public function chefs(){
        return view ('chefs');
    }
    public function reservation(){
        return view ('reservation');
    }
    public function reviews(){
        return view ('reviews');
    }
    public function contact(){
        return view ('contact');
    }


     public function store(Request $request)
    {
        Contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'subject' => $request->subject,
        'phone' => $request->phone,
        'message' => $request->message,
    ]); 
    
    return redirect()->back()->with('success', 'Message sent successfully!');
}
    
}
