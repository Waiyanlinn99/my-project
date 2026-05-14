@extends('layout')

@section('layout')
  
  <form method="post" action="/employees" enctype="multipart/form-data">
    @csrf 
    <div class="form-group">
    <label for="formGroupExampleInput">Enter Employee Name</label>
    <input type="text" class="form-control" name="name" placeholder="Name">
    </div>
    <div class="form-group">
    <label for="formGroupExampleInput2">Enter Password</label>
    <input type="text" class="form-control" name="password" placeholder="Password">
    </div>
    <div class="form-group">
    <label for="formGroupExampleInput2">Enter ID</label>
    <input type="text" class="form-control" name="id" placeholder="id">
    </div>
    <div class="form-group">
    <label for="formGroupExampleInput2">Enter role</label>
    <input type="text" class="form-control" name="role" placeholder="Role">
    </div>
    <div class="form-group">
    <label for="formGroupExampleInput2">Enter profile</label>
    <input type="file" class="form-control" name="profile" placeholder="">
    </div>
  <button type="submit">Submit</button>
</form>
@endsection