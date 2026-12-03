<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;

class PendingCountController extends Controller
{
    public function __invoke()
    {
        return response()->json([
            'pending' => Payment::where('status', Payment::PENDING)->count(),
        ]);
    }
}
