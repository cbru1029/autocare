@extends('layouts.app')

@section('title', 'Service Record Details')

@section('content')

<h1 class="mb-4">Service Record Details</h1>

<div class="card shadow-sm">
    <div class="card-body">

        <p>
            <strong>Vehicle:</strong>

            <a href="{{ route('vehicles.show', $serviceRecord->vehicle) }}">
                {{ $serviceRecord->vehicle->make }}
                {{ $serviceRecord->vehicle->model }}
                ({{ $serviceRecord->vehicle->registration_number }})
            </a>
        </p>

        <p>
            <strong>Service Type:</strong>

            <a href="{{ route('service-types.show', $serviceRecord->serviceType) }}">
                {{ $serviceRecord->serviceType->name }}
            </a>
        </p>

        <p>
            <strong>Service Date:</strong>
            {{ $serviceRecord->service_date }}
        </p>

        <p>
            <strong>Service Mileage:</strong>
            {{ number_format($serviceRecord->mileage) }} km
        </p>

        <p>
            <strong>Service Cost:</strong>
            €{{ number_format($serviceRecord->cost, 2) }}
        </p>

        <p>
            <strong>Notes:</strong>
            {{ $serviceRecord->notes ?? 'No notes available.' }}
        </p>

        <a href="{{ route('service-records.edit', $serviceRecord) }}"
           class="btn btn-warning">
            Edit Service Record
        </a>

        <a href="{{ route('service-records.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </div>
</div>

@endsection