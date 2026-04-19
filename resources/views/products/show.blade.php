@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="row g-4 align-items-start">
        <div class="col-md-4">
            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded">
            @else
                <div class="bg-light rounded p-5 text-center text-muted">No image uploaded</div>
            @endif
        </div>
        <div class="col-md-8">
            <h1 class="h3">{{ $product->name }}</h1>
            <p class="text-muted">{{ $product->category }}</p>
            <p>{{ $product->description }}</p>
            <div class="row g-3">
                <div class="col-md-4"><strong>Price:</strong> {{ $product->formatted_price }}</div>
                <div class="col-md-4"><strong>Stock:</strong> {{ $product->stock_quantity }}</div>
                <div class="col-md-4"><strong>Status:</strong> {{ $product->is_available ? 'Available' : 'Hidden' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
