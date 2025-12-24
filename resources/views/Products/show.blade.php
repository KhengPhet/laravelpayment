@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>{{ $product->name }}</h2>
    <img src="{{ $product->image }}" width="200" class="mb-3">
    <p>{{ $product->description }}</p>
    <p><strong>${{ number_format($product->price,0) }}</strong></p>

    <form method="POST" action="{{ route('checkout',$product->id) }}">
        @csrf
        <button class="btn btn-success">Generate KHQR</button>
    </form>
</div>
@endsection
