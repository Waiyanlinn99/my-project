<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body style="background-color: skyblue; ">
  <div class="d-flex justify-content-end align-items-center w-100">
    <img src="Images/logo from FB.jpg"
        width="100"
        height="100"
        class="square-shaped">
  </div>
  <form method="post" action="{{ route('validation') }}">
    @csrf
    <div class="form-group">
      <label for="EmployeeCode">Employee Code</label>
      <input type="text" class="form-control" name="id" placeholder="">
    </div>
    <div class="form-group">
      <label for="User Name">User Name</label>
      <input type="text" class="form-control" name="name" placeholder="">
    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Password</label>
      <input type="text" class="form-control" name="password" placeholder="">
    </div>
    <button>Submit</button>
  </form>
</body>

