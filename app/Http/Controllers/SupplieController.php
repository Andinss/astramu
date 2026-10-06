<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SupplieController extends Controller
{
    public function index()
    {
        return view('supplies.management.index');
    }   

    public function create()
    {
        return view('supplies.management.create');
    }
}
