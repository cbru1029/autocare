<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Http\Request;

class ServiceTypeController extends Controller
{
    public function index()
    {
        $serviceTypes = ServiceType::withCount('serviceRecords')
            ->orderBy('name')
            ->get();

        return view('service-types.index', compact('serviceTypes'));
    }
}