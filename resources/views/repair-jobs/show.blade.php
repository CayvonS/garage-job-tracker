@extends('layouts.app')

@section('title', 'Repair Job Details | Garage Job Tracker')

@section('content')
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('repair-jobs.index') }}" class="btn btn-outline-secondary">
            Back to repair jobs
        </a>
        <a href="{{ route('repair-jobs.edit', $job) }}" class="btn btn-outline-primary">
            Edit job
        </a>

        <form method="POST" action="{{ route('repair-jobs.destroy', $job) }}"
            onsubmit="return confirm('Delete this job and all its work items?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Delete job</button>
        </form>
    </div>

    <h1 class="h2">{{ $job->title }}</h1>
    <p>
        {{ $job->vehicle->registration }} ·
        {{ $job->scheduled_date }} ·
        {{ ucfirst(str_replace('_', ' ', $job->status)) }}
    </p>

    @if ($job->description)
        <p>{{ $job->description }}</p>
    @endif

    <h2 class="h4 mt-4">Work items</h2>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">Description</th>
                    <th scope="col">Labour hours</th>
                    <th scope="col">Hourly rate</th>
                    <th scope="col">Parts cost</th>
                    <th scope="col">Line total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($job->workItems as $item)
                    <tr>
                        <td>{{ $item->description }}</td>
                        <td>{{ $item->labour_hours }}</td>
                        <td>€{{ $item->hourly_rate }}</td>
                        <td>€{{ $item->parts_cost }}</td>
                        <td>€{{ number_format($item->lineTotalInCents() / 100, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No work items yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
     <p class="text-end fw-bold mb-3">
        Estimated job total: €{{ number_format($estimatedTotalInCents / 100, 2) }}
    </p>

    <form method="POST" action="{{ route('repair-jobs.work-items.store', $job) }}"
        class="card card-body mt-3">
        @csrf
   
        <h2 class="h5">Add a work item</h2>

        @if ($errors->any())
            <ul class="alert alert-danger list-unstyled" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input id="description" name="description" class="form-control"
                value="{{ old('description') }}" maxlength="150" required>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label for="labour_hours" class="form-label">Labour hours</label>
                <input id="labour_hours" name="labour_hours" type="number" class="form-control"
                    min="0" max="9999.99" step="0.01" value="{{ old('labour_hours', '0') }}" required>
            </div>

            <div class="col-md-4">
                <label for="hourly_rate" class="form-label">Hourly rate (€)</label>
                <input id="hourly_rate" name="hourly_rate" type="number" class="form-control"
                    min="0" max="999999.99" step="0.01" value="{{ old('hourly_rate', '0') }}" required>
            </div>

            <div class="col-md-4">
                <label for="parts_cost" class="form-label">Parts cost (€)</label>
                <input id="parts_cost" name="parts_cost" type="number" class="form-control"
                    min="0" max="999999.99" step="0.01" value="{{ old('parts_cost', '0') }}" required>
            </div>
            
        </div>
        

        <div>
            <button type="submit" class="btn btn-primary">Add work item</button>
        </div>
    </form>
@endsection
