@extends('layouts.app')

@section('title', $serviceRecord->exists ? 'Edit Service Record' : 'Add Service Record')

@section('content')

<h1 class="mb-4">
    {{ $serviceRecord->exists ? 'Edit Service Record' : 'Add Service Record' }}
</h1>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST"
              action="{{ $serviceRecord->exists
                  ? route('service-records.update', $serviceRecord)
                  : route('service-records.store') }}">

            @csrf

            @if($serviceRecord->exists)
                @method('PUT')
            @endif

            <div class="mb-3">

                <label for="vehicle_id" class="form-label">
                    Vehicle
                </label>

                <select name="vehicle_id"
                        id="vehicle_id"
                        class="form-select"
                        required>

                    <option value="">Select a vehicle</option>

                    @foreach($vehicles as $vehicle)

                        <option value="{{ $vehicle->id }}"
                            @selected(old('vehicle_id', $serviceRecord->vehicle_id) == $vehicle->id)>

                            {{ $vehicle->make }}
                            {{ $vehicle->model }}
                            ({{ $vehicle->registration_number }})
                            - {{ number_format($vehicle->mileage) }} km

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label for="service_type_id" class="form-label">
                    Service Type
                </label>

                <select name="service_type_id"
                        id="service_type_id"
                        class="form-select"
                        required>

                    <option value="">Select a service type</option>

                    @foreach($serviceTypes as $serviceType)

                        <option value="{{ $serviceType->id }}"
                            @selected(old('service_type_id', $serviceRecord->service_type_id) == $serviceType->id)>

                            {{ $serviceType->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label for="service_date" class="form-label">
                    Service Date
                </label>

                <input type="date"
                       name="service_date"
                       id="service_date"
                       class="form-control"
                       value="{{ old('service_date', $serviceRecord->service_date ?? date('Y-m-d')) }}"
                       max="{{ date('Y-m-d') }}"
                       required>

            </div>

            <div class="mb-3">

                <label for="mileage" class="form-label">
                    Service Mileage (km)
                </label>

                <input type="number"
                       name="mileage"
                       id="mileage"
                       class="form-control"
                       value="{{ old('mileage', $serviceRecord->mileage) }}"
                       min="0"
                       max="2147483647"
                       required>

            </div>

            <div class="mb-3">

                <label for="cost" class="form-label">
                    Service Cost (€)
                </label>

                <input type="number"
                       name="cost"
                       id="cost"
                       class="form-control"
                       value="{{ old('cost', $serviceRecord->cost) }}"
                       min="0"
                       max="99999999.99"
                       step="0.01"
                       required>

            </div>

            <div class="mb-3">

                <label for="notes" class="form-label">
                    Notes
                </label>

                <textarea name="notes"
                          id="notes"
                          class="form-control"
                          rows="4"
                          maxlength="1000">{{ old('notes', $serviceRecord->notes) }}</textarea>

            </div>

            <button type="submit" class="btn btn-primary">
                Save Service Record
            </button>

            <a href="{{ route('service-records.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection