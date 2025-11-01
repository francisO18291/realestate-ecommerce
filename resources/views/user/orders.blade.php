@extends('layouts.app')

@section('content')
<style>
  h3{
    font-size: 2em;
    color: green;
  }

  </style>
<h3>My Orders</h3>
<table class="table table-bordered">
  <thead>
  <tr>
    <th>ID</th>
    <th>Date</th>
    <th>Total</th>
    <th>Status</th>
  </tr>
  </thead>
  <tbody>
  @foreach($orders as $order)
  <tr>
    <td>{{ $order->id }}</td>
    <td>{{ $order->created_at->format('Y-m-d') }}</td>
    <td>KES {{ $order->total }}</td>
    <td>{{ ucfirst($order->status) }}</td>
  </tr>
  @endforeach
  </tbody>
</table>
@endsection
