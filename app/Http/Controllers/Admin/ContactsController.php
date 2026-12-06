<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\contact;

class ContactsController extends Controller
{
    public function index()
    {
        $contacts = contact::latest()->get();

        return view('admin.contacts.index', compact('contacts'));
    }

    
}

