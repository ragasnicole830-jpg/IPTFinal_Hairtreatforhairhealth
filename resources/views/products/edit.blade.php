@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h1 class="h3 mb-4">Edit Product</h1>
    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('products._form')
        <button class="btn btn-success mt-4" type="submit">Update Product</button>
    </form>
</div>
@endsection
