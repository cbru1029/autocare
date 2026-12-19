@extends('layouts.app')

@section('title', 'Service Types')

@section('content')

<h1 class="mb-4">Service Types</h1>

<p class="text-muted">
    Manage maintenance categories and service intervals.
</p>

<div class="card shadow-sm">
    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Interval</th>
                    <th>Records</th>
                </tr>
            </thead>

            <tbody>
                @forelse($serviceTypes as $serviceType)
                    <tr>
                        <td>{{ $serviceType->name }}</td>

                        <td>
                            {{ $serviceType->description ?? 'No description' }}
                        </td>

                        <td>
                            @if($serviceType->interval_km)
                                {{ number_format($serviceType->interval_km) }} km
                            @else
                                As required
                            @endif
                        </td>

                        <td>
                            {{ $serviceType->service_records_count }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            No service types found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>
</div>

@endsection