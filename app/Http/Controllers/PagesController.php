<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function index() 
    {
        return view('home');
    }

    public function about() 
    {
        return view('about');
    }

    public function characters() 
    {
        return view('characters');
    }

    public function basic_calculator() 
    {
        return view('basic_calculator');
    }

    public function advanced_calculator() 
    {
        return view('advanced_calculator');
    }

    public function crud() 
    {
        return view('crud');
    }

    public function baza() 
    {
        return view('baza');
    }
}
