<?php

namespace App\Http\Controllers;
use App\Http\Controller\MyController;
abstract class Controller
{
    public function index(){
        return view ('index');
    }
    public function about(){
        return view('about');
    }
    public function home(){
        return view ('home');
    }
}
