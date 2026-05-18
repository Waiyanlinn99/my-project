@extends('layout')

@section('layout')

<form action="/checkin" method="post">
    @csrf
    <button>Checkin</button>
</form>
<form action="/checkout" method="post">
    @csrf
    <button>Checkout</button>
</form>

<a href="/showtime" class="btn btn-primary">Check-In/Out History</a>
<a href="/salarys" class="btn btn-success">Check Salary</a>

@endsection