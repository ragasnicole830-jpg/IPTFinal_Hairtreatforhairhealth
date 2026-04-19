@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Service Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $service->name ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $service->price ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Duration (mins)</label>
        <input type="number" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', $service->duration_minutes ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" value="{{ old('category', $service->category ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="4" class="form-control" required>{{ old('description', $service->description ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="service_active" name="is_active" @checked(old('is_active', $service->is_active ?? true))>
            <label class="form-check-label" for="service_active">Active service</label>
        </div>
    </div>
</div>
