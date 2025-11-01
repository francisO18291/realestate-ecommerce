@extends('layouts.app')

@section('content')
<h2>✅ Payment Successful!</h2>
<p>{{ session('message') }}</p>
<a href="{{ url('/products') }}">Back to shop</a>
@endsection