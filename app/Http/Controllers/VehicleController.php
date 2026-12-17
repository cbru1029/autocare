<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::query();

        if ($request->filled('search') && is_string($request->search)) {
            $query->where('make', 'like', '%' . $request->search . '%');
        }

        if ($request->sort === 'oldest') {
            $query->orderBy('year', 'asc');
        } elseif ($request->sort === 'mileage') {
            $query->orderBy('mileage', 'desc');
        } else {
            $query->orderBy('year', 'desc');
        }

        $vehicles = $query->get();

        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $vehicle = new Vehicle();

        return view('vehicles.create', compact('vehicle'));
    }

    public function store(Request $request)
    {
        $data = $this->validateVehicle($request);

        $baseSlug = Str::slug(
            $data['make'] . '-' .
            $data['model'] . '-' .
            $data['registration_number']
        );

        $slug = $baseSlug;
        $number = 2;

        while (Vehicle::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $number;
            $number++;
        }

        $data['slug'] = $slug;

        Vehicle::create($data);

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle added successfully.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load('serviceRecords.serviceType');

        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $this->validateVehicle($request, $vehicle);

        $vehicle->update($data);

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->serviceRecords()->exists()) {
            return redirect()->route('vehicles.index')
                ->with('error', 'Cannot delete a vehicle with service records.');
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle deleted successfully.');
    }

    private function validateVehicle(Request $request, Vehicle $vehicle = null)
    {
        $registrationRule = Rule::unique(
            'vehicles',
            'registration_number'
        );

        if ($vehicle) {
            $registrationRule->ignore($vehicle);
        }

        $minimumMileage = $vehicle
            ? ($vehicle->serviceRecords()->max('mileage') ?? 0)
            : 0;

        return $request->validate([
            'make' => 'required|string|max:60',
            'model' => 'required|string|max:60',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'registration_number' => [
                'required',
                'string',
                'max:15',
                'regex:/^[A-Za-z0-9]+$/',
                $registrationRule
            ],
            'mileage' => 'required|integer|min:' . $minimumMileage . '|max:2147483647',
        ]);
    }
}