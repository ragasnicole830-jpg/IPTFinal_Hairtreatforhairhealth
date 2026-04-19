@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Dashboard</h1>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Today's Appointments</h5>
                    <h2>{{ $stats['today_appointments'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Customers</h5>
                    <h2>{{ $stats['total_customers'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Revenue Today</h5>
                    <h2>₱{{ number_format($stats['revenue_today'], 2) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Monthly Revenue</h5>
                    <h2>₱{{ number_format($stats['revenue_month'], 2) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Popular Services -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5>Most Popular Services This Month</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr><th>Service</th><th>Bookings</th><th>Revenue</th></tr>
                        </thead>
                        <tbody>
                            @foreach($popularServices as $service)
                            <tr>
                                <td>{{ $service->service->name }}</td>
                                <td>{{ $service->total }}</td>
                                <td>₱{{ number_format($service->total * $service->service->price, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Appointments -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Appointments</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr><th>Customer</th><th>Service</th><th>Date</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($recentAppointments as $appointment)
                            <tr>
                                <td>{{ $appointment->customer->user->name }}</td>
                                <td>{{ $appointment->service->name }}</td>
                                <td>{{ $appointment->formatted_date }}</td>
                                <td>
                                    <span class="badge bg-{{ $appointment->status_badge }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock Alert -->
    @if($lowStockProducts->count() > 0)
    <div class="alert alert-warning">
        <h5><i class="fas fa-exclamation-triangle"></i> Low Stock Alert</h5>
        <ul>
            @foreach($lowStockProducts as $product)
            <li>{{ $product->name }} - Only {{ $product->stock_quantity }} left!</li>
            @endforeach
        </ul>
    </div>
    @endif
</div>
@endsection