@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="h3 mb-4">Appointment Details</h1>
    <div class="row g-3">
        <div class="col-md-6"><strong>Customer:</strong> {{ $appointment->customer->user->name }}</div>
        <div class="col-md-6"><strong>Email:</strong> {{ $appointment->customer->user->email }}</div>
        <div class="col-md-6"><strong>Service:</strong> {{ $appointment->service->name }}</div>
        <div class="col-md-6"><strong>Stylist:</strong> {{ $appointment->stylist_name ?: 'Not assigned' }}</div>
        <div class="col-md-6"><strong>Date:</strong> {{ $appointment->formatted_date }}</div>
        <div class="col-md-6"><strong>Status:</strong> {{ str($appointment->status)->replace('_', ' ')->title() }}</div>
        <div class="col-md-6"><strong>Price:</strong> PHP {{ number_format($appointment->price, 2) }}</div>
        <div class="col-12"><strong>Notes:</strong> {{ $appointment->notes ?: 'None' }}</div>
    </div>
</div>
@endsection
