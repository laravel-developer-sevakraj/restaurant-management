<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\contact;


class AdminController extends Controller

{
  public function index()
    {
        $contacts = contact::latest()->get();

        return view('admin.index', compact('contacts'));
    }
     
}
