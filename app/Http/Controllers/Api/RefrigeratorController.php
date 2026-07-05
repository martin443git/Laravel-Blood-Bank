<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RefrigeratorResource;
use App\Models\Refrigerator;
use Illuminate\Http\Request;

class RefrigeratorController extends Controller
{
    public function index()
    {
        return RefrigeratorResource::collection(Refrigerator::with(['bloodBank', 'temperatureLogs' => fn ($query) => $query->latest()->take(5)])->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'blood_bank_id' => 'required|exists:blood_banks,id',
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'temperature_range_min' => 'nullable|numeric',
            'temperature_range_max' => 'nullable|numeric',
            'status' => 'nullable|string',
        ]);

        $refrigerator = Refrigerator::create($validated);

        return new RefrigeratorResource($refrigerator->load('bloodBank'));
    }

    public function show(Refrigerator $refrigerator)
    {
        return new RefrigeratorResource($refrigerator->load(['bloodBank', 'temperatureLogs']));
    }

    public function update(Request $request, Refrigerator $refrigerator)
    {
        $validated = $request->validate([
            'blood_bank_id' => 'sometimes|required|exists:blood_banks,id',
            'name' => 'sometimes|required|string|max:255',
            'location' => 'nullable|string|max:255',
            'temperature_range_min' => 'nullable|numeric',
            'temperature_range_max' => 'nullable|numeric',
            'status' => 'nullable|string',
        ]);

        $refrigerator->update($validated);

        return new RefrigeratorResource($refrigerator->refresh()->load('bloodBank'));
    }

    public function destroy(Refrigerator $refrigerator)
    {
        $refrigerator->delete();

        return response()->json(['message' => 'Refrigerator deleted']);
    }

    public function riskAnalysis(Refrigerator $refrigerator)
    {
        $logs = $refrigerator->temperatureLogs()->orderBy('recorded_at')->get();
        $totalMinutes = $logs->count();
        $unsafeMinutes = $logs->where('status', 'warning')->count() + $logs->where('status', 'critical')->count();

        $average = $logs->avg('temperature');
        $highest = $logs->max('temperature');
        $lowest = $logs->min('temperature');
        $riskPercentage = $totalMinutes > 0 ? round(($unsafeMinutes / $totalMinutes) * 100, 2) : 0;

        return response()->json([
            'refrigerator_id' => $refrigerator->id,
            'average_temperature' => round($average ?? 0, 2),
            'highest_temperature' => $highest ?? 0,
            'lowest_temperature' => $lowest ?? 0,
            'total_minutes' => $totalMinutes,
            'unsafe_minutes' => $unsafeMinutes,
            'risk_percentage' => $riskPercentage,
            'temperature_logs' => $logs,
        ]);
    }
}
