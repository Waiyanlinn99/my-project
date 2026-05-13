@extends('layout')

@section('layout')
    @if (session('role')== 'Admin')
      <a href="/addtime"    style=" float: right; padding: 10px 20px; background-color: green; color: white; text-decoration: none;border-radius: 5px;">Add new record</a>  
    @endif
   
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
            @if (session('role')=='Admin')
                <td style="padding: 10px;"><a href="{{ url('/edittime/'.$employee->id) }}" class="btn btn-warning">Edit</a></td>
            @endif
            
        </tr>  
        @endforeach
        <tr>
            <td></td>
            <td style="padding: 10px;"><a href="/earlyout" class="btn btn-warning">Early check-out</a></td>
            <td style="padding: 10px;"><a href="/latetime" class="btn btn-warning">Late check-in</a></td>
            <td style="padding: 10px;"><a href="/">Back</a></td>
        </tr>
    </table>

@endsection