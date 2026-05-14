@extends('layout')

@section('layout')
    <br>
    <br>
    <table style="margin: 0 auto; border-collapse: collapse; color: black;">
        <tr>
        <th style="padding: 10px; border: 1px solid black;">Employee ID</th>
        <th style="padding: 10px; border: 1px solid black;">Name</th>
        <th style="padding: 10px; border: 1px solid black;">Password</th>
        <th style="padding: 10px; border: 1px solid black;">Role</th>
        <th style="padding: 10px; border: 1px solid black;">Profile</th>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->id }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->name }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->password }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->role }}</td>
            <td style="padding: 10px; border: 1px solid black;">
            <img src="{{ asset('storage/'.$employee->profile) }}" width="150"></td>
            
        </tr>  
        <tr>
            <td></td>
            <td></td>
            <td style="padding: 10px;"><a href="/showtime">Check-In/Out History</a></td>
            <td style="padding: 10px;"><a href="/employees">Back</a></td>
        </tr>

        

    
@endsection