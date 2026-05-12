@extends('layout')

@section('layout')

<form method="get" action='/images'>
    @csrf
    <input type="file" name="file" >
    <input type="submit">
</form>

@endsection