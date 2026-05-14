<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body style="background-color: skyblue; ">
    <form action="/addprofile" method="POST" enctype="multipart/form-data">

    @csrf
    <div class="form-group">
    <label for="formGroupExampleInput">Enter Profile Picture</label>
    <input type="file" name="propic">
    </div>
    <input type="submit">
    </form>

    <a href="/showprofile">show profile</a>
</body>
