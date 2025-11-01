@extends('layouts.app')

@section('content')
<style>
  body{
    text-align: center;
  }
  input{
    width: 300px;
    margin: 2px;
  }
  h3{
    font-size: 3em;
    color: green;
  }
  button{
    color: blue;
    margin:1%;
    border: 5px;
    background-color: burlywood;
    border-radius: 10px;
    padding: 10px;
  }
  label{
    margin-right: 0%;
    color: red;
  }
</style>


<h3>Edit Profile</h3>

<form method="POST" action="{{ route('user.update') }}" enctype="multipart/form-data">
  @csrf
  <label>Full name </label><br>
  <input type="text" name="name" value="{{ $user->name }}" placeholder="Name" required><br>
  <label>Email address </label><br>
  <input type="email" name="email" value="{{ $user->email }}" required><br>
  <label>Phone number </label><br>
  <input type="text" name="phone" value="{{ $user->phone }}" placeholder="Phone"><br>
  <label>Profile picture</label><br>
  <input type="file" name="avatar"><br>
  <button type="submit">UPDATE PROFILE</button>
</form>
@endsection