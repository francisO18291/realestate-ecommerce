@extends('layouts.app')

@section('content')
<style>
h2 {
        font-size: 3em;
        color: green;
        
    }
    a{
        color: blue;
    }
    body{
        text-align: center;
        
    }

</style>

<h2>{{ $user->name }}</h2>
<div style="display: flex; justify-content: center; align-items: center;"><img src="{{ $user->avatar ? asset('avatars/' . $user->avatar) : asset('default-avatar.png') }}" width="120" height="120" alt="Centered Image"></div>
<p>Email: {{ $user->email }}</p>
<p>Phone: {{ $user->phone  }}</p></br>
<a href="{{ route('user.edit') }}">Edit Profile</a> |
<a href="{{ route('user.orders') }}">My Orders</a> |
<a href="{{ route('user.address') }}">My Address</a>
@endsection
