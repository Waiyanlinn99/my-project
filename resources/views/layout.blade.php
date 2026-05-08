<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body style="background-color: skyblue; ">
        {{-- <div style="display: flex; justify-content: center; align-items: center;">
        <img width="200px" height="200px" src="{{ asset('Images/logo from FB.jpg') }}"  alt="">
        </div> --}}
        {{-- <div class="d-flex align-items-center">
            <i class="fa fa-user"></i>
            <span class="ms-2">{{ session('name') }}</span>
        </div> --}}
        {{-- <div class="d-flex align-items: 200px">
            <img src="Images/logo from FB.jpg"
         width="40"
         height="40"
         class="rounded-circle">

        <span class="ms-2">
        {{ session('name') }}
        </span>
        </div> --}}
        <div class="d-flex justify-content-end align-items-center w-100">
            <img src="Images/logo from FB.jpg"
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