@extends('layouts.app')

@section('title', 'Book a Job | Garage Job Tracker')

@section('content')
    <h1 class="h2 mb-3">Book a repair job</h1>

    @if ($vehicles->isEmpty())
        <div class="alert alert-info">Add a vehicle before booking a repair job.</div>
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary">Add vehicle</a>
    @else
        <form method="POST" action="{{ route('repair-jobs.store') }}" class="card card-body">
            @csrf

            @if ($errors->any())
                <ul class="alert alert-danger list-unstyled" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            @include('repair-jobs._fields', ['job' => null])

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Book job</button>
                <a href="{{ route('repair-jobs.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    @endif
@endsection
