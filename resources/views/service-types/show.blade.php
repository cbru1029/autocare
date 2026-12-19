@extends('layouts.app')

@section('title', $serviceType->name)

@section('content')

<h1 class="mb-4">{{ $serviceType->name }}</h1>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <p>
            <strong>Service Name:</strong>
            {{ $serviceType->name }}
        </p>

        <p>
            <strong>Description:</strong>
            {{ $serviceType->description ?? 'No description' }}
        </p>

        <p>
            <strong>Service Interval:</strong>

            @if($serviceType->interval_km)
                {{ number_format($serviceType->interval_km) }} km
            @else
                As required
            @endif
        </p>

        <a href="{{ route('service-types.edit', $serviceType) }}"
           class="btn btn-warning">
            Edit Service Type
        </a>

        <a href="{{ route('service-types.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </div>
</div>

<h2>Associated Maintenance Records</h2>

<div class="card shadow-sm">
    <div class="table-responsive">

        <table class="table mb-0">

            <thead class="table-dark">
                <tr>
                    <th>Vehicle</th>
                    <th>Date</th>
                    <th>Mileage</th>
                    <th>Cost</th>
                </tr>
            </thead>

            <tbody>

                @forelse($serviceType->serviceRecords as $record)

                    <tr>
                        <td>
                            <a href="{{ route('vehicles.show', $record->vehicle) }}">
                                {{ $record->vehicle->make }}
                                {{ $record->vehicle->model }}
                            </a>
                        </td>

                        <td>{{ $record->service_date }}</td>

                        <td>{{ number_format($record->mileage) }} km</td>

                        <td>€{{ number_format($record->cost, 2) }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center py-4">
                            No associated maintenance records.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection