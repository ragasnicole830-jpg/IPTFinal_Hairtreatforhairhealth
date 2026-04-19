@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="h3 mb-4">Edit Appointment</h1>
    <form method="POST" action="{{ route('appointments.update', $appointment) }}">
        @csrf
        @method('PUT')
        @include('appointments._form')
        <button class="btn btn-success mt-4" type="submit">Update Appointment</button>
    </form>
</div>
@endsection
