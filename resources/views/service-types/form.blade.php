@extends('layouts.app')

@section('title', $serviceType->exists ? 'Edit Service Type' : 'Add Service Type')

@section('content')

<h1 class="mb-4">
    {{ $serviceType->exists ? 'Edit Service Type' : 'Add Service Type' }}
</h1>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST"
              action="{{ $serviceType->exists
                  ? route('service-types.update', $serviceType)
                  : route('service-types.store') }}">

            @csrf

            @if($serviceType->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="name" class="form-label">
                    Service Name
                </label>

                <input type="text"
                       name="name"
                       id="name"
                       class="form-control"
                       value="{{ old('name', $serviceType->name) }}"
                       maxlength="100"
                       required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">
                    Description
                </label>

                <textarea name="description"
                          id="description"
                          class="form-control"
                          maxlength="1000"
                          rows="4">{{ old('description', $serviceType->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="interval_km" class="form-label">
                    Service Interval (km)
                </label>

                <input type="number"
                       name="interval_km"
                       id="interval_km"
                       class="form-control"
                       value="{{ old('interval_km', $serviceType->interval_km) }}"
                       min="1"
                       max="2147483647">

                <div class="form-text">
                    Leave empty if the service has no fixed mileage interval.
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Service Type
            </button>

            <a href="{{ route('service-types.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection