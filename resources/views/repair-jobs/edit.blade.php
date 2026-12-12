@extends('layouts.app')

@section('title', 'Edit Repair Job | Garage Job Tracker')

@section('content')
    <h1 class="h2 mb-3">Edit repair job</h1>

    <form method="POST" action="{{ route('repair-jobs.update', $job) }}" class="card card-body">
        @csrf
        @method('PATCH')

        @if ($errors->any())
            <ul class="alert alert-danger list-unstyled" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @include('repair-jobs._fields', ['job' => $job])

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select" required>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $job->status) === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="{{ route('repair-jobs.show', $job) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection
