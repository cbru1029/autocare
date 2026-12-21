<?php

namespace App\Http\Controllers;

use App\Models\ServiceRecord;
use App\Models\Vehicle;
use App\Models\ServiceType;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ServiceRecordController extends Controller
{
public function index(Request $request)
{
    $query = ServiceRecord::with('vehicle', 'serviceType');

    $vehicles = Vehicle::orderBy('make')
        ->orderBy('model')
        ->get();

    $serviceTypes = ServiceType::orderBy('name')->get();

    $vehicleId = filter_var(
        $request->query('vehicle_id'),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $serviceTypeId = filter_var(
        $request->query('service_type_id'),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($vehicleId) {
        $query->where('vehicle_id', $vehicleId);
    }

    if ($serviceTypeId) {
        $query->where('service_type_id', $serviceTypeId);
    }

    $sort = $request->query('sort', 'newest');

    if (!in_array($sort, [
        'newest', 'oldest', 'highest_cost', 'lowest_cost'
    ], true)) {
        $sort = 'newest';
    }

    switch ($sort) {
        case 'oldest':
            $query->orderBy('service_date', 'asc');
            break;

        case 'highest_cost':
            $query->orderBy('cost', 'desc');
            break;

        case 'lowest_cost':
            $query->orderBy('cost', 'asc');
            break;

        default:
            $query->orderBy('service_date', 'desc');
            break;
    }

    $serviceRecords = $query->orderBy('id', 'desc')->get();

    return view('service-records.index', compact(
        'serviceRecords',
        'vehicles',
        'serviceTypes',
        'vehicleId',
        'serviceTypeId',
        'sort'
    ));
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