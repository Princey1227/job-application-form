<div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" value="{{ old('name', $application->name ?? '') }}" class="form-control" required>
</div>
<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" value="{{ old('email', $application->email ?? '') }}" class="form-control" required>
</div>
<div class="mb-3">
    <label>Phone</label>
    <input type="text" name="phone" value="{{ old('phone', $application->phone ?? '') }}" class="form-control" required>
</div>
<div class="mb-3">
    <label>Age</label>
    <input type="number" name="age" value="{{ old('age', $application->age ?? '') }}" class="form-control" required>
</div>
<div class="mb-3">
    <label>Photo</label>
    <input type="file" name="photo" class="form-control">
    @if(isset($application) && $application->photo)
        <img src="{{ asset('storage/' . $application->photo) }}" width="100" class="mt-2">
    @endif
</div>
<button type="submit" class="btn btn-success">{{ $button }}</button>
