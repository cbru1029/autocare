<?php

namespace App\Http\Controllers;

use App\Models\ServiceRecord;
use Illuminate\Http\Request;

class ServiceRecordController extends Controller
{
    public function index()
    {
        $serviceRecords = ServiceRecord::with('vehicle', 'serviceType')
            ->orderBy('service_date', 'desc')
            ->get();

        return view('service-records.index', compact('serviceRecords'));
    }
}