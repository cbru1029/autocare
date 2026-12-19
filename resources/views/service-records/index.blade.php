@extends('layouts.app')

@section('title', 'Service Records')

@section('content')

<h1 class="mb-4">Service Records</h1>

<p class="text-muted">
    View vehicle maintenance history and servicing expenses.
</p>

<div class="card shadow-sm">
    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-dark">
                <tr>
                    <th>Vehicle</th>
                    <th>Service Type</th>
                    <th>Service Date</th>
                    <th>Mileage</th>
                    <th>Cost</th>
                </tr>
            </thead>

            <tbody>

                @forelse($serviceRecords as $record)

                    <tr>
                        <td>
                            <a href="{{ route('vehicles.show', $record->vehicle) }}">
                                {{ $record->vehicle->make }}
                                {{ $record->vehicle->model }}
                            </a>
                        </td>

                        <td>
                            <a href="{{ route('service-types.show', $record->serviceType) }}">
                                {{ $record->serviceType->name }}
                            </a>
                        </td>

                        <td>{{ $record->service_date }}</td>

                        <td>{{ number_format($record->mileage) }} km</td>

                        <td>€{{ number_format($record->cost, 2) }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center py-4">
                            No service records found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection