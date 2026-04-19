@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="h3 mb-1">Service Performance</h1>
    <p class="text-muted">{{ $startDate }} to {{ $endDate }}</p>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Base Price</th>
                    <th>Total Bookings</th>
                    <th>Completed</th>
                    <th>Total Revenue</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($servicePerformance as $service)
                    <tr>
                        <td>{{ $service->name }}</td>
                        <td>PHP {{ number_format($service->price, 2) }}</td>
                        <td>{{ $service->total_bookings }}</td>
                        <td>{{ $service->completed_count }}</td>
                        <td>PHP {{ number_format($service->total_revenue, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">No service activity found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
