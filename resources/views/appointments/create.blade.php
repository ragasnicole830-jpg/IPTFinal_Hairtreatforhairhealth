@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="h3 mb-4">Book Appointment</h1>
    <form method="POST" action="{{ route('appointments.store') }}">
        @include('appointments._form')
        <button class="btn btn-success mt-4" type="submit">Save Appointment</button>
    </form>
</div>
@endsection
