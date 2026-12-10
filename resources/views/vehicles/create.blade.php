@extends('layouts.app')

@section('title', 'Add Vehicle | Garage Job Tracker')

@section('content')
    <h1 class="h2 mb-3">Add vehicle</h1>

    <form method="POST" action="{{ route('vehicles.store') }}" class="card card-body">
        @csrf

        <div class="mb-3">
            <label for="registration" class="form-label">Registration</label>
            <input id="registration" name="registration" type="text"
                class="form-control @error('registration') is-invalid @enderror"
                value="{{ old('registration') }}" maxlength="20" required>
            @error('registration')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="make" class="form-label">Make</label>
            <input id="make" name="make" type="text"
                class="form-control @error('make') is-invalid @enderror"
                value="{{ old('make') }}" maxlength="80" required>
            @error('make')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="model" class="form-label">Model</label>
            <input id="model" name="model" type="text"
                class="form-control @error('model') is-invalid @enderror"
                value="{{ old('model') }}" maxlength="80" required>
            @error('model')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save vehicle</button>
            <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
                Cancel
            </a>
        </div>
    </form>
@endsection
