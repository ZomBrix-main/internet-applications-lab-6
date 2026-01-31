<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    public function showAll(){
        $authors = Author::all();
        return view("baza", ['authors' => $authors]);
    }
}
