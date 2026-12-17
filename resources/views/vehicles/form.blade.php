<div class="mb-3">
    <label for="make" class="form-label">Manufacturer</label>

    <input type="text" name="make" id="make"
           class="form-control"
           value="{{ old('make', $vehicle->make) }}"
           maxlength="60" required>
</div>

<div class="mb-3">
    <label for="model" class="form-label">Model</label>

    <input type="text" name="model" id="model"
           class="form-control"
           value="{{ old('model', $vehicle->model) }}"
           maxlength="60" required>
</div>

<div class="mb-3">
    <label for="year" class="form-label">Year</label>

    <input type="number" name="year" id="year"
           class="form-control"
           value="{{ old('year', $vehicle->year) }}"
           min="1900" max="{{ date('Y') + 1 }}" required>
</div>

<div class="mb-3">
    <label for="registration_number" class="form-label">
        Registration Number
    </label>

    <input type="text"
           name="registration_number"
           id="registration_number"
           class="form-control"
           value="{{ old('registration_number', $vehicle->registration_number) }}"
           maxlength="15"
           pattern="[A-Za-z0-9]+"
           required>
</div>

<div class="mb-3">
    <label for="mileage" class="form-label">
        Current Mileage (km)
    </label>

    <input type="number" name="mileage" id="mileage"
           class="form-control"
           value="{{ old('mileage', $vehicle->mileage) }}"
           min="0" max="2147483647" required>
</div>

<button type="submit" class="btn btn-primary">
    Save Vehicle
</button>

<a href="{{ route('vehicles.index') }}"
   class="btn btn-secondary">
    Cancel
</a>