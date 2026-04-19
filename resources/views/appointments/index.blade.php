@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Appointments</h1>
    <a href="{{ route('appointments.create') }}" class="btn btn-success">Book Appointment</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Stylist</th>
                    <th>Status</th>
                    <th>Price</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->customer->user->name }}</td>
                        <td>{{ $appointment->service->name }}</td>
                        <td>{{ $appointment->formatted_date }}</td>
                        <td>{{ $appointment->stylist_name ?: 'Not assigned' }}</td>
                        <td><span class="badge text-bg-{{ $appointment->status_badge }}">{{ str($appointment->status)->replace('_', ' ')->title() }}</span></td>
                        <td>PHP {{ number_format($appointment->price, 2) }}</td>
                        <td class="text-end">
                            <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('appointments.destroy', $appointment) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">No appointments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $appointments->links() }}
</div>
@endsection
