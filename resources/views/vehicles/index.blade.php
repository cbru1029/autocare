@extends('layouts.app')

@section('title', 'Vehicles')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Vehicles</h1>

    <a href="{{ route('vehicles.create') }}"
       class="btn btn-primary">
        + Add Vehicle
    </a>
</div>

<p class="text-muted">
    Manage your vehicles and view their maintenance history.
</p>

<form method="GET"
      action="{{ route('vehicles.index') }}"
      class="row g-2 mb-4">

    <div class="col-md-5">
        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search by manufacturer"
               value="{{ is_string(request('search')) ? request('search') : '' }}">
    </div>

    <div class="col-md-4">
        <select name="sort" class="form-select">
            <option value="newest"
                @selected(request('sort') == 'newest')>
                Newest vehicles
            </option>

            <option value="oldest"
                @selected(request('sort') == 'oldest')>
                Oldest vehicles
            </option>

            <option value="mileage"
                @selected(request('sort') == 'mileage')>
                Highest mileage
            </option>
        </select>
    </div>

    <div class="col-md-3">
        <button class="btn btn-dark">Filter</button>

        <a href="{{ route('vehicles.index') }}"
           class="btn btn-outline-secondary">
            Reset
        </a>
    </div>

</form>

<div class="card shadow-sm">
    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-dark">
                <tr>
                    <th>Make</th>
                    <th>Model</th>
                    <th>Year</th>
                    <th>Registration</th>
                    <th>Mileage</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($vehicles as $vehicle)

                    <tr>
                        <td>{{ $vehicle->make }}</td>
                        <td>{{ $vehicle->model }}</td>
                        <td>{{ $vehicle->year }}</td>
                        <td>{{ $vehicle->registration_number }}</td>
                        <td>{{ number_format($vehicle->mileage) }} km</td>

                        <td>
                            <a href="{{ route('vehicles.show', $vehicle) }}"
                               class="btn btn-sm btn-info">
                                View
                            </a>

                            <a href="{{ route('vehicles.edit', $vehicle) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('vehicles.destroy', $vehicle) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this vehicle?')">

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
                            No vehicles found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection