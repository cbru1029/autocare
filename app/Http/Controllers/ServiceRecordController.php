<?php

namespace App\Http\Controllers;

use App\Models\ServiceRecord;
use App\Models\Vehicle;
use App\Models\ServiceType;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ServiceRecordController extends Controller
{
    public function index()
    {
        $serviceRecords = ServiceRecord::with('vehicle', 'serviceType')
            ->orderBy('service_date', 'desc')
            ->get();

        return view('service-records.index', compact('serviceRecords'));
    }

    public function create()
    {
        $serviceRecord = new ServiceRecord();

        return $this->form($serviceRecord);
    }

    public function store(Request $request)
    {
        $data = $this->validateServiceRecord($request);

        ServiceRecord::create($data);

        return redirect()->route('service-records.index')
            ->with('success', 'Service record added successfully.');
    }

    public function show(ServiceRecord $serviceRecord)
    {
        $serviceRecord->load('vehicle', 'serviceType');

        return view('service-records.show', compact('serviceRecord'));
    }

    public function edit(ServiceRecord $serviceRecord)
    {
        return $this->form($serviceRecord);
    }

    public function update(Request $request, ServiceRecord $serviceRecord)
    {
        $data = $this->validateServiceRecord($request);

        $serviceRecord->update($data);

        return redirect()->route('service-records.index')
            ->with('success', 'Service record updated successfully.');
    }

    public function destroy(ServiceRecord $serviceRecord)
    {
        $serviceRecord->delete();

        return redirect()->route('service-records.index')
            ->with('success', 'Service record deleted successfully.');
    }

    private function form(ServiceRecord $serviceRecord)
    {
        $vehicles = Vehicle::orderBy('make')
            ->orderBy('model')
            ->get();

        $serviceTypes = ServiceType::orderBy('name')->get();

        return view('service-records.form', compact(
            'serviceRecord',
            'vehicles',
            'serviceTypes'
        ));
    }

    private function validateServiceRecord(Request $request)
    {
        $data = $request->validate([
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'service_type_id' => 'required|integer|exists:service_types,id',
            'service_date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'mileage' => 'required|integer|min:0|max:2147483647',
            'cost' => 'required|numeric|min:0|max:99999999.99|decimal:0,2',
            'notes' => 'nullable|string|max:1000',
        ]);

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);

        if ($data['mileage'] > $vehicle->mileage) {
            throw ValidationException::withMessages([
                'mileage' => 'Service mileage cannot exceed the current vehicle mileage. Update the vehicle mileage first.'
            ]);
        }

        return $data;
    }
}