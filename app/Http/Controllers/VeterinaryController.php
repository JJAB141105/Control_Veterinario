<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VeterinaryController extends Controller
{
    public function index()
    {
        return view('veterinary.index');
    }
}
