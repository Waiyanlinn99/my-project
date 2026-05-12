@extends('layout')

@section('layout')
<form method="get" action="{{ url('/updatetime/'.$data->id) }}">
    @csrf 
    <div class="form-group">
    <label for="formGroupExampleInput">Enter Updated Check-in Time</label>
    <input type="text" class="form-control" name="updatecheckin" placeholder="{{ $data->checkin }}">
    </div>
    <div class="form-group">
    <label for="formGroupExampleInput2">Enter Updated Check-out Time</label>
    <input type="text" class="form-control" name="updatecheckout" placeholder="{{ $data->checkout }}">
    </div>
  <button type="submit">Submit</button>
</form>

@endsection