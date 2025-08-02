@extends('layouts.app')

@section('content')
<div class="form-container">
    <h2>View Application (Read Only)</h2>
    <div><strong>Name:</strong> {{ $application->name }}</div>
    <div><strong>Email:</strong> {{ $application->email }}</div>
    <div><strong>Phone:</strong> {{ $application->phone }}</div>
    <div><strong>Age:</strong> {{ $application->age }}</div>
    <div><strong>Photo:</strong><br>
        @if($application->photo)
            <img src="{{ asset('storage/' . $application->photo) }}" width="120">
        @endif
    </div>
    <a href="{{ route('applications.index') }}" class="btn btn-secondary mt-3">← Back</a>
</div>
@endsection
