@extends('layouts.app')

@section('title', $vehicle->make . ' ' . $vehicle->model)

@section('content')

<h1 class="mb-4">
    {{ $vehicle->make }} {{ $vehicle->model }}
</h1>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <p><strong>Make:</strong> {{ $vehicle->make }}</p>

        <p><strong>Model:</strong> {{ $vehicle->model }}</p>

        <p><strong>Year:</strong> {{ $vehicle->year }}</p>

        <p>
            <strong>Registration:</strong>
            {{ $vehicle->registration_number }}
        </p>

        <p>
            <strong>Current Mileage:</strong>
            {{ number_format($vehicle->mileage) }} km
        </p>

        <a href="{{ route('vehicles.edit', $vehicle) }}"
           class="btn btn-warning">
            Edit Vehicle
        </a>

        <a href="{{ route('vehicles.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </div>
</div>

<h2>Maintenance History</h2>

<div class="card shadow-sm">
    <div class="table-responsive">

        <table class="table mb-0">

            <thead class="table-dark">
                <tr>
                    <th>Service Type</th>
                    <th>Date</th>
                    <th>Mileage</th>
                    <th>Cost</th>
                </tr>
            </thead>

            <tbody>

                @forelse($vehicle->serviceRecords as $record)

                    <tr>
                        <td>{{ $record->serviceType->name }}</td>
                        <td>{{ $record->service_date }}</td>
                        <td>{{ number_format($record->mileage) }} km</td>
                        <td>€{{ number_format($record->cost, 2) }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            No maintenance records available.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection