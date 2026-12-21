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

        $reminders = $this->getMaintenanceReminders();

        return view('dashboard', compact(
            'totalVehicles',
            'totalServiceTypes',
            'totalServiceRecords',
            'totalExpenses',
            'recentRecords',
            'reminders'
        ));
    }

    private function getMaintenanceReminders()
    {
        $vehicles = Vehicle::with([
            'serviceRecords' => function ($query) {
                $query->orderBy('service_date', 'desc')
                    ->orderBy('mileage', 'desc')
                    ->orderBy('id', 'desc');
            }
        ])->orderBy('make')->orderBy('model')->get();

        $serviceTypes = ServiceType::where('interval_km', '>', 0)
            ->orderBy('name')
            ->get();

        $reminders = [];

        foreach ($vehicles as $vehicle) {

            foreach ($serviceTypes as $serviceType) {

                $lastService = $vehicle->serviceRecords
                    ->firstWhere('service_type_id', $serviceType->id);

                $lastMileage = null;
                $nextMileage = null;
                $remaining = null;

                $status = 'No history';
                $badge = 'secondary';

                if ($lastService) {

                    $lastMileage = $lastService->mileage;

                    $nextMileage = $lastMileage
                        + $serviceType->interval_km;

                    $remaining = $nextMileage
                        - $vehicle->mileage;

                    if ($remaining < 0) {

                        $status = 'Overdue';
                        $badge = 'danger';

                    } elseif ($remaining == 0) {

                        $status = 'Due now';
                        $badge = 'danger';

                    } elseif ($remaining <= 1000) {

                        $status = 'Due soon';
                        $badge = 'warning';

                    } else {

                        $status = 'Up to date';
                        $badge = 'success';
                    }
                }

                $reminders[] = [
                    'vehicle' => $vehicle,
                    'serviceType' => $serviceType,
                    'lastMileage' => $lastMileage,
                    'nextMileage' => $nextMileage,
                    'remaining' => $remaining,
                    'status' => $status,
                    'badge' => $badge,
                ];
            }
        }

        return $reminders;
    }
}