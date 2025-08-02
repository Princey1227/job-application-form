@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Job Applications</h2>
        <a href="{{ route('applications.create') }}" class="btn btn-success shadow-sm">Apply Now</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table id="applicationTable" class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Age</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($applications as $application)
                <tr>
                    <td>
                        @if ($application->photo)
                        <img src="{{ asset('storage/' . $application->photo) }}" class="rounded" width="80" height="80">
                        @else
                        <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>{{ $application->name }}</td>
                    <td>{{ $application->email }}</td>
                    <td>{{ $application->phone }}</td>
                    <td>{{ $application->age }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('applications.show', $application->id) }}" class="btn btn-info btn-sm">View</a>
                            <a href="{{ route('applications.edit', $application->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('applications.destroy', $application->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this application?')">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('applicationForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            const email = form.querySelector('input[name="email"]');
            const phone = form.querySelector('input[name="phone"]');
            const age = form.querySelector('input[name="age"]');
            
            // Email validation
            if (!email.value.endsWith('@gmail.com')) {
                e.preventDefault();
                alert('Please enter a valid Gmail address');
                email.focus();
                return;
            }
            
            // Phone validation (Indian mobile)
            if (!/^[6-9]\d{9}$/.test(phone.value)) {
                e.preventDefault();
                alert('Please enter a valid 10-digit Indian mobile number');
                phone.focus();
                return;
            }
            
            // Age validation
            const ageValue = parseInt(age.value);
            if (isNaN(ageValue) || ageValue < 18 || ageValue > 60) {
                e.preventDefault();
                alert('Age must be between 18 and 60 years');
                age.focus();
                return;
            }
        });
    }
});
</script>
@endsection