@extends('layout')

@section('layout')

  <a href="/employees" class="btn btn-primary">Back</a>
  
  <form method="post" action="/employees/{{ $employee->id }}" enctype="multipart/form-data">
    @csrf 
    @method('PUT')
    <div class="form-group">
    <label for="formGroupExampleInput">Enter Employee Name</label>
    <input type="text" class="form-control" name="name" placeholder="{{ $employee->name }}">
    </div>
    <div class="form-group">
    <label for="formGroupExampleInput2">Enter Password</label>
    <input type="text" class="form-control" name="password" placeholder="{{ $employee->password }}">
    </div>
    <div class="form-group">
    <label for="formGroupExampleInput2">Enter ID</label>
    <input type="text" class="form-control" name="id" placeholder="{{ $employee->id }}">
    </div>
    <div class="form-group">
    <label for="formGroupExampleInput2">Enter role</label>
    <input type="text" class="form-control" name="role" placeholder="{{ $employee->role }}">
    </div>
    <div class="form-group">
    <label for="formGroupExampleInput2">Enter profile</label>
    <input type="file" class="form-control" name="profile" placeholder="">
    </div>
  <button type="submit">Submit</button>
</form>
@endsection