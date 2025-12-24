@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Products</h2>
    <div class="row">
        @foreach ($products as $product)
        <div class="col-md-4 mb-3">
            <div class="card">
                <img src="{{ $product->image }}" class="card-img-top" alt="">
                <div class="card-body">
                    <h5>{{ $product->name }}</h5>
                    <p>{{ $product->description }}</p>
                    <p><strong>${{ number_format($product->price,0) }}</strong></p>
                    <a href="{{ route('product.show',$product->id) }}" class="btn btn-primary">
                        Buy
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection