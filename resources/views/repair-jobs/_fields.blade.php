<div class="mb-3">
    <label for="vehicle_id" class="form-label">Vehicle</label>
    <select id="vehicle_id" name="vehicle_id"
        class="form-select @error('vehicle_id') is-invalid @enderror"
        @error('vehicle_id') aria-invalid="true" aria-describedby="vehicle_id-error" @enderror
        required>
        <option value="">Select a vehicle</option>
        @foreach ($vehicles as $vehicle)
            <option value="{{ $vehicle->id }}"
                @selected((string) old('vehicle_id', $job?->vehicle_id) === (string) $vehicle->id)>
                {{ $vehicle->registration }} — {{ $vehicle->make }} {{ $vehicle->model }}
            </option>
        @endforeach
    </select>
    @error('vehicle_id')
        <div id="vehicle_id-error" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="title" class="form-label">Job title</label>
    <input id="title" name="title" type="text"
        class="form-control @error('title') is-invalid @enderror"
        @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
        value="{{ old('title', $job?->title) }}" maxlength="120" required>
    @error('title')
        <div id="title-error" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description (optional)</label>
    <textarea id="description" name="description"
        class="form-control @error('description') is-invalid @enderror"
        @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
        rows="3" maxlength="2000">{{ old('description', $job?->description) }}</textarea>
    @error('description')
        <div id="description-error" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="scheduled_date" class="form-label">Scheduled date</label>
    <input id="scheduled_date" name="scheduled_date" type="date"
        class="form-control @error('scheduled_date') is-invalid @enderror"
        @error('scheduled_date') aria-invalid="true" aria-describedby="scheduled_date-error" @enderror
        value="{{ old('scheduled_date', $job?->scheduled_date) }}" required>
    @error('scheduled_date')
        <div id="scheduled_date-error" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
