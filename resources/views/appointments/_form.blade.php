@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Customer</label>
        <select name="customer_id" class="form-select" required>
            @foreach ($customers as $customerOption)
                <option value="{{ $customerOption->id }}" @selected(old('customer_id', $appointment->customer_id ?? '') == $customerOption->id)>
                    {{ $customerOption->user->name }} - {{ $customerOption->user->email }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Service</label>
        <select name="service_id" class="form-select" required>
            @foreach ($services as $serviceOption)
                <option value="{{ $serviceOption->id }}" @selected(old('service_id', $appointment->service_id ?? '') == $serviceOption->id)>
                    {{ $serviceOption->name }} ({{ $serviceOption->formatted_price }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Appointment Date</label>
        <input type="datetime-local" name="appointment_date" class="form-control" value="{{ old('appointment_date', isset($appointment) ? $appointment->appointment_date->format('Y-m-d\TH:i') : '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Stylist Name</label>
        <input type="text" name="stylist_name" class="form-control" value="{{ old('stylist_name', $appointment->stylist_name ?? '') }}">
    </div>
    @isset($appointment)
        <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                @foreach (['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $appointment->status) === $status)>{{ str($status)->replace('_', ' ')->title() }}</option>
                @endforeach
            </select>
        </div>
    @endisset
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="4" class="form-control">{{ old('notes', $appointment->notes ?? '') }}</textarea>
    </div>
</div>
