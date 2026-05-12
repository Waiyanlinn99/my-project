@extends('layout')

@section('layout')
    <a href="/showtime" class="btn btn-primary">Back</a>
    </table>

        <table style="margin: 0 auto; border-collapse: collapse; color: black;">
        <tr>
        <th style="padding: 10px; border: 1px solid black;">Time ID</th>
        <th style="padding: 10px; border: 1px solid black;">Employee ID</th>
        <th style="padding: 10px; border: 1px solid black;">Name</th>
        <th style="padding: 10px; border: 1px solid black;">Check-In Time</th>
        </tr>
        
        @foreach ($data as $employee)
        <tr>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->id }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->employeenumber }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->name }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->checkin }}</td>
        </tr>  
        @endforeach
    </table>

@endsection