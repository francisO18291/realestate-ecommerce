@extends('layouts.app')

@section('content')
<h2>❌ Payment Failed!</h2>
<p>Something went wrong. Please try again.</p>
<a href="{{ url('/products') }}">Back to shop</a>
@endsection