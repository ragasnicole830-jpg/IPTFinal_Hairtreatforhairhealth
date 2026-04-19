@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="h3 mb-4">Create Customer</h1>
    <form method="POST" action="{{ route('customers.store') }}">
        @include('customers._form')
        <button class="btn btn-success mt-4" type="submit">Save Customer</button>
    </form>
</div>
@endsection
