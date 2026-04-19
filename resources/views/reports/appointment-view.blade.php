@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Appointment Report</h1>
            <p class="text-muted mb-0">{{ $start_date }} to {{ $end_date }}</p>
        </div>
        <div class="text-muted">Generated {{ $generated_at->format('M d, Y h:i A') }}</div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card p-3"><div class="text-muted small">Total</div><div class="fs-4 fw-bold">{{ $summary['total_appointments'] }}</div></div></div>
        <div class="col-md-3"><div class="card p-3"><div class="text-muted small">Completed</div><div class="fs-4 fw-bold">{{ $summary['completed'] }}</div></div></div>
        <div class="col-md-3"><div class="card p-3"><div class="text-muted small">Cancelled</div><div class="fs-4 fw-bold">{{ $summary['cancelled'] }}</div></div></div>
        <div class="col-md-3"><div class="card p-3"><div class="text-muted small">Revenue</div><div class="fs-4 fw-bold">PHP {{ number_format($summary['total_revenue'], 2) }}</div></div></div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->formatted_date }}</td>
                        <td>{{ $appointment->customer->user->name }}</td>
                        <td>{{ $appointment->service->name }}</td>
                        <td>{{ str($appointment->status)->replace('_', ' ')->title() }}</td>
                        <td>PHP {{ number_format($appointment->price, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">No appointments in this range.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
