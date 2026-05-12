@extends('layout')

@section('layout')

{{ $buffer }}


<img src="{{ asset('storage/' . $buffer) }}"
     width="200">
@endsection