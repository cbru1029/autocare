<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceTypeController extends Controller
{
    public function index()
    {
        $serviceTypes = ServiceType::withCount('serviceRecords')
            ->orderBy('name')
            ->get();

        return view('service-types.index', compact('serviceTypes'));
    }

    public function create()
    {
        $serviceType = new ServiceType();

        return view('service-types.form', compact('serviceType'));
    }

    public function store(Request $request)
    {
        $data = $this->validateServiceType($request);

        ServiceType::create($data);

        return redirect()->route('service-types.index')
            ->with('success', 'Service type added successfully.');
    }

    public function show(ServiceType $serviceType)
    {
        $serviceType->load('serviceRecords.vehicle');

        return view('service-types.show', compact('serviceType'));
    }

    public function edit(ServiceType $serviceType)
    {
        return view('service-types.form', compact('serviceType'));
    }

    public function update(Request $request, ServiceType $serviceType)
    {
        $data = $this->validateServiceType($request, $serviceType);

        $serviceType->update($data);

        return redirect()->route('service-types.index')
            ->with('success', 'Service type updated successfully.');
    }

    public function destroy(ServiceType $serviceType)
    {
        if ($serviceType->serviceRecords()->exists()) {
            return redirect()->route('service-types.index')
                ->with('error', 'Cannot delete a service type with existing service records.');
        }

        $serviceType->delete();

        return redirect()->route('service-types.index')
            ->with('success', 'Service type deleted successfully.');
    }

    private function validateServiceType(
        Request $request,
        ?ServiceType $serviceType = null
    ) {
        $nameRule = Rule::unique('service_types', 'name');

        if ($serviceType) {
            $nameRule->ignore($serviceType);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:100', $nameRule],
            'description' => 'nullable|string|max:1000',
            'interval_km' => 'nullable|integer|min:1|max:2147483647',
        ]);
    }
}