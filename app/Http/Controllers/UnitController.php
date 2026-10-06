<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        return view('units.index');
    }
    public function create()
    {
        return view('units.create');
    }
}
