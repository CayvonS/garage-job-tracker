@extends('layouts.app')

@section('title', 'Repair Jobs | Garage Job Tracker')

@section('content')
    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h2 mb-0">Repair Jobs</h1>
        <a href="{{ route('repair-jobs.create') }}" class="btn btn-primary">Book a job</a>
    </div>

    <form method="GET" action="{{ route('repair-jobs.index') }}"
        class="row g-2 align-items-end mb-3">
        <div class="col-sm-4">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-sm-4">
            <label for="sort" class="form-label">Scheduled date</label>
            <select id="sort" name="sort" class="form-select">
                <option value="earliest" @selected($sort === 'earliest')>Earliest first</option>
                <option value="latest" @selected($sort === 'latest')>Latest first</option>
            </select>
        </div>

        <div class="col-sm-auto d-flex gap-2">
            <button type="submit" class="btn btn-primary">Apply</button>
            <a href="{{ route('repair-jobs.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">Job</th>
                    <th scope="col">Vehicle</th>
                    <th scope="col">Scheduled date</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jobs as $job)
                    <tr>
                        <td><a href="{{ route('repair-jobs.show', $job) }}">{{ $job->title }}</a></td>
                        <td>{{ $job->vehicle->registration }}</td>
                        <td>{{ $job->scheduled_date }}</td>
                        <td>{{ $statuses[$job->status] ?? $job->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            {{ $status === '' ? 'No repair jobs have been booked yet.' : 'No repair jobs match the selected status.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
