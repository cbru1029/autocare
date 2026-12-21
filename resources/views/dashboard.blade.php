@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h1 class="mb-2">Dashboard</h1>

<p class="text-muted mb-4">
    Overview of your vehicles and maintenance expenses.
</p>

<div class="row g-3 mb-4">

    <div class="col-md-6 col-lg-3">

        <div class="card shadow-sm border-primary h-100">
            <div class="card-body">

                <h6 class="text-muted">Total Vehicles</h6>

                <h2 class="text-primary">
                    {{ $totalVehicles }}
                </h2>

                <a href="{{ route('vehicles.index') }}"
                   class="btn btn-sm btn-outline-primary">
                    View Vehicles
                </a>

            </div>
        </div>

    </div>

    <div class="col-md-6 col-lg-3">

        <div class="card shadow-sm border-success h-100">
            <div class="card-body">

                <h6 class="text-muted">Service Types</h6>

                <h2 class="text-success">
                    {{ $totalServiceTypes }}
                </h2>

                <a href="{{ route('service-types.index') }}"
                   class="btn btn-sm btn-outline-success">
                    View Service Types
                </a>

            </div>
        </div>

    </div>

    <div class="col-md-6 col-lg-3">

        <div class="card shadow-sm border-info h-100">
            <div class="card-body">

                <h6 class="text-muted">Service Records</h6>

                <h2 class="text-info">
                    {{ $totalServiceRecords }}
                </h2>

                <a href="{{ route('service-records.index') }}"
                   class="btn btn-sm btn-outline-info">
                    View Service Records
                </a>

            </div>
        </div>

    </div>

    <div class="col-md-6 col-lg-3">

        <div class="card shadow-sm border-warning h-100">
            <div class="card-body">

                <h6 class="text-muted">Total Expenses</h6>

                <h2>
                    €{{ number_format($totalExpenses, 2) }}
                </h2>

                <p class="text-muted mb-0">
                    Total maintenance costs
                </p>

            </div>
        </div>

    </div>

</div>

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Recent Service Records</h2>

    <a href="{{ route('service-records.create') }}"
       class="btn btn-primary">
        + Add Service Record
    </a>

</div>

<div class="card shadow-sm">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-dark">

                <tr>
                    <th>Vehicle</th>
                    <th>Service Type</th>
                    <th>Date</th>
                    <th>Cost</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($recentRecords as $record)

                    <tr>

                        <td>
                            {{ $record->vehicle->make }}
                            {{ $record->vehicle->model }}
                        </td>

                        <td>
                            {{ $record->serviceType->name }}
                        </td>

                        <td>{{ $record->service_date }}</td>

                        <td>
                            €{{ number_format($record->cost, 2) }}
                        </td>

                        <td>

                            <a href="{{ route('service-records.show', $record) }}"
                               class="btn btn-sm btn-info">
                                View
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center py-4">
                            No service records available.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="mt-3">

    <a href="{{ route('service-records.index') }}"
       class="btn btn-outline-secondary">
        View All Service Records
    </a>

</div>

<div class="mt-5">

    <h2 class="mb-3">Maintenance Reminders</h2>

    <p class="text-muted">
        Upcoming and overdue maintenance based on vehicle mileage.
    </p>

    <div class="card shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-dark">

                    <tr>
                        <th>Vehicle</th>
                        <th>Service Type</th>
                        <th>Current Mileage</th>
                        <th>Last Service</th>
                        <th>Next Service</th>
                        <th>Remaining</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($reminders as $reminder)

                        <tr>

                            <td>
                                <a href="{{ route('vehicles.show', $reminder['vehicle']) }}">
                                    {{ $reminder['vehicle']->make }}
                                    {{ $reminder['vehicle']->model }}
                                </a>
                            </td>

                            <td>
                                {{ $reminder['serviceType']->name }}
                            </td>

                            <td>
                                {{ number_format($reminder['vehicle']->mileage) }} km
                            </td>

                            <td>
                                @if($reminder['lastMileage'] !== null)

                                    {{ number_format($reminder['lastMileage']) }} km

                                @else

                                    -

                                @endif
                            </td>

                            <td>
                                @if($reminder['nextMileage'] !== null)

                                    {{ number_format($reminder['nextMileage']) }} km

                                @else

                                    -

                                @endif
                            </td>

                            <td>
                                @if($reminder['remaining'] === null)

                                    -

                                @elseif($reminder['remaining'] < 0)

                                    <span class="text-danger">
                                        {{ number_format(abs($reminder['remaining'])) }} km overdue
                                    </span>

                                @else

                                    {{ number_format($reminder['remaining']) }} km

                                @endif
                            </td>

                            <td>
                                <span class="badge text-bg-{{ $reminder['badge'] }}">
                                    {{ $reminder['status'] }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No maintenance reminders available.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection