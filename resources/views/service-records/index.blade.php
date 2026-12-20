@extends('layouts.app')

@section('title', 'Service Records')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>Service Records</h1>

    <a href="{{ route('service-records.create') }}"
       class="btn btn-primary">
        + Add Service Record
    </a>

</div>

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
                    <th>Actions</th>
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

                        <td>

                            <a href="{{ route('service-records.show', $record) }}"
                               class="btn btn-sm btn-info">
                                View
                            </a>

                            <a href="{{ route('service-records.edit', $record) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('service-records.destroy', $record) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this service record?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center py-4">
                            No service records found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection