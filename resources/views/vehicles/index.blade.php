@extends('layouts.app')

@section('title', 'Vehicles | Garage Job Tracker')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h2 mb-0">Vehicles</h1>
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
            Add vehicle
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped bg-white">
            <thead>
                <tr>
                    <th scope="col">Registration</th>
                    <th scope="col">Make</th>
                    <th scope="col">Model</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($vehicles as $vehicle)
                    <tr>
                        <td>{{ $vehicle->registration }}</td>
                        <td>{{ $vehicle->make }}</td>
                        <td>{{ $vehicle->model }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-body-secondary">
                            No vehicles have been added yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
