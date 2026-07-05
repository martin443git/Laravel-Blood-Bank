<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TemperatureLogResource;
use App\Jobs\ProcessTemperatureAlert;
use App\Models\TemperatureLog;
use Illuminate\Http\Request;

class TemperatureLogController extends Controller
{
    public function index(Request $request)
    {
        $query = TemperatureLog::with('refrigerator');

        if ($request->filled('refrigerator_id')) {
            $query->where('refrigerator_id', $request->refrigerator_id);
        }

        return TemperatureLogResource::collection($query->latest('recorded_at')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'refrigerator_id' => 'required|exists:refrigerators,id',
            'temperature' => 'required|numeric',
            'recorded_at' => 'required|date',
            'status' => 'required|in:safe,warning,critical',
        ]);

        $log = TemperatureLog::create($validated);

        if ($log->status === 'critical') {
            ProcessTemperatureAlert::dispatch($log);
        }

        return new TemperatureLogResource($log->load('refrigerator'));
    }

    public function show(TemperatureLog $temperatureLog)
    {
        return new TemperatureLogResource($temperatureLog->load('refrigerator'));
    }

    public function update(Request $request, TemperatureLog $temperatureLog)
    {
        $validated = $request->validate([
            'refrigerator_id' => 'sometimes|required|exists:refrigerators,id',
            'temperature' => 'sometimes|required|numeric',
            'recorded_at' => 'sometimes|required|date',
            'status' => 'sometimes|required|in:safe,warning,critical',
        ]);

        $temperatureLog->update($validated);

        return new TemperatureLogResource($temperatureLog->refresh()->load('refrigerator'));
    }

    public function destroy(TemperatureLog $temperatureLog)
    {
        $temperatureLog->delete();

        return response()->json(['message' => 'Temperature log deleted']);
    }
}
