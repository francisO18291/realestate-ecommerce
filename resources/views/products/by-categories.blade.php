@extends('layouts.app')
@section('content')
<h2>{{$categories->name}}</h2>

<div class="row">
    @forelse($products as $product)
    <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <img src="{{ $product->image ? asset('images/' . $product->image) : asset('default.avatar.png')}}" 
                         class="card-img-top" alt="{{ $product->name }}" 
                         style="height:200px; object-fit:cover;">
                    <div class="card-body text-center">
                        <h5>{{ $product->name }}</h5>
                        <p class="price">Ksh {{ number_format($product->price, 2) }}</p>

                        @if($product->stock > 0)
                        <form action="{{route('cart.add',$product->id)}}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary">Add to cart</button>
                        </form>
                        
                        @else
                            <p class="out-of-stock">Out of Stock</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">No products available right now.</p>
        
    @endforelse
    
@endsection