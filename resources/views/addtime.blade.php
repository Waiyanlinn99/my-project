@extends('layout')

@section('layout')
<form method="post" action="/storetime">
    @csrf 
    <div class="form-group">
    <label for="formGroupExampleInput">Enter Employee Number</label>
    <input type="text" class="form-control" name="enumber" placeholder="">
    </div>
    <div class="form-group">
    <label for="formGroupExampleInput2">Enter Employee Name</label>
    <input type="text" class="form-control" name="ename" placeholder="">
    </div>
    <div class="form-group">
    <label for="formGroupExampleInput2">Enter Check-in Time</label>
    <input type="text" class="form-control" name="checkintime" placeholder="">
    </div>
    <div class="form-group">
    <label for="formGroupExampleInput2">Enter role</label>
    <input type="text" class="form-control" name="checkouttime" placeholder="">
    </div>
  <button type="submit">Submit</button>
</form>

@endsection