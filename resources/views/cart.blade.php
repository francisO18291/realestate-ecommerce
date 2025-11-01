@extends('layouts.app')

@section('content')

<style>
    h2{
        font-size: 200%;
        color: darkgreen;
    }
    h3{
        font-size: 130%;
        color: crimson;
    }
</style>
<div class="container mt-4">
    <h2>🛒 SHOPPING CART</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(empty($cart))
        <h3>CART IS EMPTY. PLEASE ADD SOME PRODUCTS TO VIEW</h3>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $id => $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td><img src="{{ asset('images/' . $item['image']) }}" width="70"></td>
                    <td>Ksh {{ number_format($item['price'], 2) }}</td>
                    <td>
                        
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex">
                            @csrf
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control form-control-sm w-50">
                            <button class="btn btn-sm btn-success ms-2">Update</button>
                        </form>
                    </td>
                    <td>Ksh {{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                    <td>
                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-danger">Remove</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h4 class="text-end">Total: Ksh {{ number_format($total, 2) }}</h4>

        <div class="text-end">
            <form action="{{ route('cart.clear') }}" method="POST" style="display:inline-block;">
                @csrf
                <button class="btn btn-outline-danger">Clear Cart</button>
            </form>
            <a href="{{ route('checkout') }}" class="btn btn-success">Proceed to Checkout</a>
        </div>
    @endif
</div>
@endsection