@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="h3 mb-4">Create Product</h1>
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @include('products._form')
        <button class="btn btn-success mt-4" type="submit">Save Product</button>
    </form>
</div>
@endsection
