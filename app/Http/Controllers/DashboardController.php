<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\ServiceType;
use App\Models\ServiceRecord;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVehicles = Vehicle::count();

        $totalServiceTypes = ServiceType::count();

        $totalServiceRecords = ServiceRecord::count();

        $totalExpenses = ServiceRecord::sum('cost');

        $recentRecords = ServiceRecord::with('vehicle', 'serviceType')
            ->orderBy('service_date', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalVehicles',
            'totalServiceTypes',
            'totalServiceRecords',
            'totalExpenses',
            'recentRecords'
        ));
    }
}