<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BloodBagResource;
use App\Models\BloodBag;
use Illuminate\Http\Request;

class BloodBagController extends Controller
{
    public function index(Request $request)
    {
        $query = BloodBag::with('refrigerator');

        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('expiring_within')) {
            $query->whereBetween('expiry_date', [now()->toDateString(), now()->addDays((int) $request->expiring_within)->toDateString()]);
        }

        return BloodBagResource::collection($query->latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'refrigerator_id' => 'nullable|exists:refrigerators,id',
            'bag_number' => 'required|string|unique:blood_bags,bag_number',
            'blood_group' => 'required|string|max:5',
            'donor_name' => 'required|string|max:255',
            'collection_date' => 'required|date',
            'expiry_date' => 'required|date|after_or_equal:collection_date',
            'quantity_ml' => 'required|integer|min:1',
            'status' => 'nullable|in:available,reserved,dispatched,expired',
        ]);

        if (isset($validated['status'])) {
            $validated['status'] = strtolower($validated['status']);
        }

        $bag = BloodBag::create($validated);

        return new BloodBagResource($bag->load('refrigerator'));
    }

    public function show(BloodBag $bloodBag)
    {
        return new BloodBagResource($bloodBag->load('refrigerator'));
    }

    public function update(Request $request, BloodBag $bloodBag)
    {
        $validated = $request->validate([
            'refrigerator_id' => 'sometimes|nullable|exists:refrigerators,id',
            'bag_number' => 'sometimes|required|string|unique:blood_bags,bag_number,' . $bloodBag->id,
            'blood_group' => 'sometimes|required|string|max:5',
            'donor_name' => 'sometimes|required|string|max:255',
            'collection_date' => 'sometimes|required|date',
            'expiry_date' => 'sometimes|required|date|after_or_equal:collection_date',
            'quantity_ml' => 'sometimes|required|integer|min:1',
            'status' => 'nullable|in:available,reserved,dispatched,expired',
        ]);

        if (isset($validated['status'])) {
            $validated['status'] = strtolower($validated['status']);
        }

        $bloodBag->update($validated);

        return new BloodBagResource($bloodBag->refresh()->load('refrigerator'));
    }

    public function destroy(BloodBag $bloodBag)
    {
        $bloodBag->delete();

        return response()->json(['message' => 'Blood bag deleted']);
    }

    public function expiringSoon()
    {
        $bags = BloodBag::whereBetween('expiry_date', [now()->toDateString(), now()->addDay()->toDateString()])
            ->with('refrigerator')
            ->get();

        return BloodBagResource::collection($bags);
    }

    public function expired()
    {
        $bags = BloodBag::whereDate('expiry_date', '<', now()->toDateString())
            ->with('refrigerator')
            ->get();

        return BloodBagResource::collection($bags);
    }

    public function nearRiskPercentage()
    {
        $total = BloodBag::count();
        $nearRisk = BloodBag::whereBetween('expiry_date', [now()->toDateString(), now()->addDays(7)->toDateString()])->count();
        $percentage = $total > 0 ? round(($nearRisk / $total) * 100, 2) : 0;

        return response()->json([
            'near_risk_count' => $nearRisk,
            'total_blood_bags' => $total,
            'near_risk_percentage' => $percentage,
        ]);
    }
}
