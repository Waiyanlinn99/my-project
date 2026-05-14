<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body style="background-color: skyblue; ">
        <div class="d-flex justify-content-end align-items-center w-100">
            <img src="{{ asset('storage/'.session('profile')) }}" 
                width="50"
                height="50"
                class="rounded-circle">

            <span class="ms-2">
                {{ session('name') }}
                <br>
                {{ session('role') }}
            </span>
        </div>

    @yield('layout')
    
</body>