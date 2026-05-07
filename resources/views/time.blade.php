@extends('layout')

@section('layout')

@if(isset($intime))
    <p>{{ $intime }} for now</p>
@endif
<form method="GET" action="/time">
    <button type="submit">checkin</button>
</form>



@endsection