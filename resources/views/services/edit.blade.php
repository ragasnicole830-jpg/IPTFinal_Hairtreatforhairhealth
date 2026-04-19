@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="h3 mb-4">Edit Service</h1>
    <form method="POST" action="{{ route('services.update', $service) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('services._form')
        <button class="btn btn-success mt-4" type="submit">Update Service</button>
    </form>
</div>
@endsection
