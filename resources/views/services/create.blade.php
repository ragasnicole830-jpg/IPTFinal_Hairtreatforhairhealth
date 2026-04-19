@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="h3 mb-4">Create Service</h1>
    <form method="POST" action="{{ route('services.store') }}" enctype="multipart/form-data">
        @include('services._form')
        <button class="btn btn-success mt-4" type="submit">Save Service</button>
    </form>
</div>
@endsection
