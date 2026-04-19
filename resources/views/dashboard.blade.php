@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Salon operations, customer activity, and service insights in one place.</p>
    </div>
    <a href="{{ route('appointments.create') }}" class="btn btn-success">New Appointment</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Total Appointments</div>
            <div class="fs-3 fw-bold">{{ $stats['total_appointments'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Today</div>
            <div class="fs-3 fw-bold">{{ $stats['today_appointments'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Revenue Today</div>
            <div class="fs-3 fw-bold">PHP {{ number_format($stats['revenue_today'], 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted small">Revenue This Month</div>
            <div class="fs-3 fw-bold">PHP {{ number_format($stats['revenue_month'], 2) }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-3">
            <h2 class="h5">Recent Appointments</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentAppointments as $appointment)
                            <tr>
                                <td>{{ $appointment->customer->user->name }}</td>
                                <td>{{ $appointment->service->name }}</td>
                                <td>{{ $appointment->formatted_date }}</td>
                                <td><span class="badge text-bg-{{ $appointment->status_badge }}">{{ str($appointment->status)->replace('_', ' ')->title() }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">No appointments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-3 mb-4">
            <h2 class="h5">Popular Services</h2>
            <ul class="list-group list-group-flush">
                @forelse ($popularServices as $service)
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span>{{ $service->service?->name ?? 'Unknown service' }}</span>
                        <strong>{{ $service->total }}</strong>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">No service data yet.</li>
                @endforelse
            </ul>
        </div>
        <div class="card p-3">
            <h2 class="h5">Low Stock Products</h2>
            <ul class="list-group list-group-flush">
                @forelse ($lowStockProducts as $product)
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span>{{ $product->name }}</span>
                        <strong>{{ $product->stock_quantity }}</strong>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Inventory levels look healthy.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
