@extends('layouts.app')

@section('content')
<div class="form-container">
    <a href="{{ route('applications.index') }}" class="btn btn-secondary mb-3">← Back</a>
    <h2>Edit Application</h2>
    <form method="POST" action="{{ route('applications.update', $application->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('applications._form', ['button' => 'Update'])
    </form>
</div>
@endsection
