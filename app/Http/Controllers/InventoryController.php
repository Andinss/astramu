<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
     public function index()
    {
        return view('inventories.index');
    }

    public function create()
    {
        return view('inventories.create');
    }
}
