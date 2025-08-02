@extends('layouts.app')

@section('content')
<div class="form-container">
    <h2>Apply Now – Join Our Team!</h2>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Error messages --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="applicationForm" action="{{ route('applications.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required value="{{ old('phone') }}">
        </div>

        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control" required value="{{ old('age') }}">
        </div>

        <div class="mb-3">
            <label>Photo</label>
            <input type="file" name="photo" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Submit Application</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('applicationForm');

        if (form) {
            form.addEventListener('submit', function (e) {
                const email = form.querySelector('input[name="email"]');
                const phone = form.querySelector('input[name="phone"]');
                const age = form.querySelector('input[name="age"]');

                if (!email.value.endsWith('@gmail.com')) {
                    e.preventDefault();
                    alert('Please enter a valid Gmail address');
                    email.focus();
                    return;
                }

                if (!/^[6-9]\d{9}$/.test(phone.value)) {
                    e.preventDefault();
                    alert('Please enter a valid 10-digit Indian mobile number');
                    phone.focus();
                    return;
                }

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
