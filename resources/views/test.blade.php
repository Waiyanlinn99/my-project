@extends('layout')

@section('layout')

<p>{{ $user->id }}</p>
<p>{{ $user->name }}</p>

<form action="/checkin" method="post">
    @csrf
    <button>Checkin</button>
</form>
<form action="/checkout" method="post">
    @csrf
    <button>Checkout</button>
</form>

@endsection