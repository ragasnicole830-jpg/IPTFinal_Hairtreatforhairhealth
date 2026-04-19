@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $customer->user->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $customer->user->email ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Password {{ isset($customer) ? '(leave blank to keep current)' : '' }}</label>
        <input type="password" name="password" class="form-control" {{ isset($customer) ? '' : 'required' }}>
    </div>
    <div class="col-md-6">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" {{ isset($customer) ? '' : 'required' }}>
    </div>
    <div class="col-md-4">
        <label class="form-label">Loyalty Points</label>
        <input type="number" name="loyalty_points" class="form-control" value="{{ old('loyalty_points', $customer->loyalty_points ?? 0) }}">
    </div>
    <div class="col-md-8">
        <label class="form-label">Preferred Hairstylist</label>
        <input type="text" name="preferred_hairstylist" class="form-control" value="{{ old('preferred_hairstylist', $customer->preferred_hairstylist ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="4" class="form-control">{{ old('notes', $customer->notes ?? '') }}</textarea>
    </div>
</div>
