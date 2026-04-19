@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="row g-4 align-items-start">
        <div class="col-md-4">
            @if ($service->image)
                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="img-fluid rounded">
            @else
                <div class="bg-light rounded p-5 text-center text-muted">No image uploaded</div>
            @endif
        </div>
        <div class="col-md-8">
            <h1 class="h3">{{ $service->name }}</h1>
            <p class="text-muted">{{ $service->category }}</p>
            <p>{{ $service->description }}</p>
            <div class="row g-3">
                <div class="col-md-4"><strong>Price:</strong> {{ $service->formatted_price }}</div>
                <div class="col-md-4"><strong>Duration:</strong> {{ $service->duration_minutes }} mins</div>
                <div class="col-md-4"><strong>Bookings:</strong> {{ $service->appointments_count }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
