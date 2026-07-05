<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BloodBag;
use App\Models\BloodBank;
use App\Models\Refrigerator;
use App\Models\TemperatureLog;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();
        $totalBags = BloodBag::count();
        $expiredBags = BloodBag::whereDate('expiry_date', '<', now()->toDateString())->count();
        $availableStockByGroup = BloodBag::selectRaw('blood_group, COUNT(*) as total')->groupBy('blood_group')->get();
        $activeRefrigerators = Refrigerator::where('status', '!=', 'critical')->count();
        $criticalAlerts = TemperatureLog::where('status', 'critical')->count();
        $avgTemperature = TemperatureLog::where('recorded_at', '>=', $today)->avg('temperature');

        return response()->json([
            'total_blood_bags' => $totalBags,
            'available_stock_by_blood_group' => $availableStockByGroup,
            'refrigerator_health_score' => round((100 - ($criticalAlerts * 5)), 2),
            'critical_temperature_alerts' => $criticalAlerts,
            'average_temperature_for_today' => round($avgTemperature ?? 0, 2),
            'total_expired_bags' => $expiredBags,
            'active_refrigerators' => $activeRefrigerators,
            'blood_banks' => BloodBank::count(),
        ]);
    }
}
