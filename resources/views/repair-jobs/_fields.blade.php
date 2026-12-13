<div class="mb-3">
    <label for="vehicle_id" class="form-label">Vehicle</label>
    <select id="vehicle_id" name="vehicle_id" class="form-select" required>
        <option value="">Select a vehicle</option>
        @foreach ($vehicles as $vehicle)
            <option value="{{ $vehicle->id }}"
                @selected((string) old('vehicle_id', $job?->vehicle_id) === (string) $vehicle->id)>
                {{ $vehicle->registration }} — {{ $vehicle->make }} {{ $vehicle->model }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="title" class="form-label">Job title</label>
    <input id="title" name="title" type="text" class="form-control"
        value="{{ old('title', $job?->title) }}" maxlength="120" required>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description (optional)</label>
    <textarea id="description" name="description" class="form-control"
        rows="3" maxlength="2000">{{ old('description', $job?->description) }}</textarea>
</div>

<div class="mb-3">
    <label for="scheduled_date" class="form-label">Scheduled date</label>
    <input id="scheduled_date" name="scheduled_date" type="date" class="form-control"
        value="{{ old('scheduled_date', $job?->scheduled_date) }}" required>
</div>
