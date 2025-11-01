@extends('layouts.app')

@section('content')
<style>
  h3{
    font-size: 2em;
    color: green;
  }
  body{
    text-align: center;
  }
  input{
    width: 300px;
    margin: 2px
  }
  button{
    background-color:burlywood;
    color: blue;
    margin: 2%;
    border-radius: 10px;
    padding: 10px;
  }
  label{
    color: red;
  }

  </style>
<h3>Shipping Address</h3>

<form method="POST" action="{{ route('user.address.update') }}">
  @csrf
  <label>Physical address</label><br>
  <input type="text" name="address" value="{{ $user->address }}" placeholder="Address" required><br>
  <label>Your shiping county</label><br>
  <input type="text" name="city" value="{{ $user->city }}" placeholder="City" required><br>
  <label>Postal code</label><br>
  <input type="text" name="postal_code" value="{{ $user->postal_code }}" placeholder="Postal Code" required><br>
  <button type="submit">Save Address</button>
</form>
@endsection