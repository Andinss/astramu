<?php

namespace App\Http\Controllers\SupplyRequests\User;

use App\Http\Controllers\Controller;
use App\Models\SupplyRequest;
use Illuminate\Http\Request;

class SupplyRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = SupplyRequest::with(['supply', 'approvedBy'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('supply-requests.user.index', compact('requests'));
    }

    public function show(SupplyRequest $supplyRequest)
    {
        abort_if($supplyRequest->user_id !== request()->user()->id, 403);
        $supplyRequest->load(['supply', 'approvedBy', 'user']);

        return view('supply-requests.user.show', compact('supplyRequest'));
    }
}