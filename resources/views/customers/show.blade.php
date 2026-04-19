@extends('layouts.app')

@section('content')
<div class="card p-4 mb-4">
    <h1 class="h3">{{ $customer->user->name }}</h1>
    <p class="text-muted">{{ $customer->user->email }}</p>
    <div class="row g-3">
        <div class="col-md-4"><strong>Loyalty Points:</strong> {{ $customer->loyalty_points }}</div>
        <div class="col-md-4"><strong>Preferred Stylist:</strong> {{ $customer->preferred_hairstylist ?: 'Not set' }}</div>
        <div class="col-md-4"><strong>Total Appointments:</strong> {{ $customer->appointments->count() }}</div>
        <div class="col-12"><strong>Notes:</strong> {{ $customer->notes ?: 'None' }}</div>
    </div>
</div>

<div class="card p-3">
    <h2 class="h5">Appointment History</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customer->appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->formatted_date }}</td>
                        <td>{{ $appointment->service->name }}</td>
                        <td>{{ str($appointment->status)->replace('_', ' ')->title() }}</td>
                        <td>PHP {{ number_format($appointment->price, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">No appointments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
