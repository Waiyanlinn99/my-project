@extends('layout')

@section('layout')
   
   </table>

        <table style="margin: 0 auto; border-collapse: collapse; color: black;">
        <tr>
        <th style="padding: 10px; border: 1px solid black;">Time ID</th>
        <th style="padding: 10px; border: 1px solid black;">Employee ID</th>
        <th style="padding: 10px; border: 1px solid black;">Name</th>
        <th style="padding: 10px; border: 1px solid black;">Check-In Time</th>
        <th style="padding: 10px; border: 1px solid black;">Check-Out Time</th>
        </tr>
        
        @foreach ($data as $employee)
        <tr>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->id }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->employeenumber }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->name }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->checkin }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $employee->checkout }}</td>
        </tr>  
        @endforeach
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td style="padding: 10px;"><a href="/employees">Back</a></td>
        </tr>
    </table>

@endsection