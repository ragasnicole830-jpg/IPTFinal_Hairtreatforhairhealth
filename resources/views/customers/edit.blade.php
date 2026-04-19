@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="h3 mb-4">Edit Customer</h1>
    <form method="POST" action="{{ route('customers.update', $customer) }}">
        @csrf
        @method('PUT')
        @include('customers._form')
        <button class="btn btn-success mt-4" type="submit">Update Customer</button>
    </form>
</div>
@endsection
