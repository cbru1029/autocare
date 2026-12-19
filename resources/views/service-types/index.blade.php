@extends('layouts.app')

@section('title', 'Service Types')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>Service Types</h1>

    <a href="{{ route('service-types.create') }}"
       class="btn btn-primary">
        + Add Service Type
    </a>

</div>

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
                    <th>Actions</th>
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

                        <td>

                            <a href="{{ route('service-types.show', $serviceType) }}"
                               class="btn btn-sm btn-info">
                                View
                            </a>

                            <a href="{{ route('service-types.edit', $serviceType) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('service-types.destroy', $serviceType) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this service type?')">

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
                        <td colspan="5" class="text-center py-4">
                            No service types found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection