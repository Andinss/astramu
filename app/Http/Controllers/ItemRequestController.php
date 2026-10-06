<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemRequestController extends Controller
{
     public function index()
    {
        return view('item-requests.index');
    }
}
