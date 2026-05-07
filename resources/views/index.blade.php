@extends('layout')

@section('layout')
  <form method="post" action="/valid">
    @csrf
    <div class="form-group">
      <label for="EmployeeCode">Employee Code</label>
      <input type="text" class="form-control" name="id" placeholder="Employee Code like 123">
    </div>
    <div class="form-group">
      <label for="User Name">User Name</label>
      <input type="text" class="form-control" name="name" placeholder="Username">
    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Password</label>
      <input type="text" class="form-control" name="password" placeholder="Password">
    </div>
    <button>Submit</button>
  </form>
@endsection

