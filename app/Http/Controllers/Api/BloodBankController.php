<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BloodBankResource;
use App\Models\BloodBank;
use Illuminate\Http\Request;

class BloodBankController extends Controller
{
    public function index()
    {
        return BloodBankResource::collection(BloodBank::with(['refrigerators', 'users'])->get());
    }

    public function store(Request $request)
    {
        // only admins may create blood banks
        if ($request->user()?->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $bloodBank = BloodBank::create($request->only(['name', 'location', 'contact_person', 'contact_number', 'status']));

        return new BloodBankResource($bloodBank);
    }

    public function show(BloodBank $bloodBank)
    {
        return new BloodBankResource($bloodBank->load(['refrigerators', 'users']));
    }

    public function update(Request $request, BloodBank $bloodBank)
    {
        $bloodBank->update($request->only(['name', 'location', 'contact_person', 'contact_number', 'status']));

        return new BloodBankResource($bloodBank->refresh());
    }

    public function destroy(BloodBank $bloodBank)
    {
        $bloodBank->delete();

        return response()->json(['message' => 'Blood bank deleted']);
    }
}
