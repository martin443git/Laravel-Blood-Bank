<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AlertHistory;
use App\Models\Refrigerator;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index()
    {
        return response()->json(AlertHistory::latest()->get());
    }

    public function store(Request $request, Refrigerator $refrigerator)
    {
        $alert = AlertHistory::create([
            'refrigerator_id' => $refrigerator->id,
            'severity' => 'critical',
            'message' => 'Temperature remained above safe range for 10 minutes',
        ]);

        return response()->json($alert, 201);
    }
}
