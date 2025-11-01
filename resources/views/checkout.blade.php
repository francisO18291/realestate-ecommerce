@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Checkout</h2>

    <form action="{{ route('place.order') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6">
                <h4>Shipping Details</h4>
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label>Shipping Address</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', auth()->user()->address ?? '') }}" required>
                </div>
            </div>

            <div class="col-md-6">
                <h4>Your Order</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart as $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>Ksh {{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <h4 class="text-end">Grand Total: Ksh {{ number_format($total, 2) }}</h4>

                
                        
                        <h3>Select Payment Method</h3>
                        <select name="payment_method" required>
                            <option value="COD">Cash on Delivery</option>
                            <option value="PayPal">PayPal</option>
                            <option value="MPESA">M-PESA</option>
                        </select>
                        @if(old('payment_method') == 'MPESA')
                        <label>Enter M-PESA Number:</label>
                        <input type="text" name="phone" placeholder="2547XXXXXXXX" required>
                        @endif
                        <button type="submit" class="btn btn-primary">Proceed to Pay</button>

            </div>
        </div>
    </form>
</div>
@endsection