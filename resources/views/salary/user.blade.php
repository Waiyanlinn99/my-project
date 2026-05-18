@extends('layout')

@section('layout')
<table style="margin: 0 auto; border-collapse: collapse; color: black;">
        <tr>
        <th style="padding: 10px; border: 1px solid black;">Employee ID</th>
        <th style="padding: 10px; border: 1px solid black;">Salary</th>
        <th style="padding: 10px; border: 1px solid black;">Daily Payrate</th>
        <th style="padding: 10px; border: 1px solid black;">Fine </th>
        <th style="padding: 10px; border: 1px solid black;">Paid leave</th>
        <th style="padding: 10px; border: 1px solid black;">Annual leave</th>
        <th style="padding: 10px; border: 1px solid black;">without paid leave</th>
        <th style="padding: 10px; border: 1px solid black;">Overtime Day</th>
        <th style="padding: 10px; border: 1px solid black;">Total Salary</th>
        </tr>
        <tr>
        <th style="padding: 10px; border: 1px solid black;">{{ $salary->id }}</th>
        <td style="padding: 10px; border: 1px solid black;">{{ $salary->salary }}</td>
        <td style="padding: 10px; border: 1px solid black;">{{ $salary->payrate }}</td>
        <td style="padding: 10px; border: 1px solid black;">{{ $salary->fine }}</td>
        <td style="padding: 10px; border: 1px solid black;">{{ $salary->payleave }}</td>
        <td style="padding: 10px; border: 1px solid black;">{{ $salary->annualleave }}</td>
        <td style="padding: 10px; border: 1px solid black;">{{ $salary->withoutpaidleave }}</td>
        <td style="padding: 10px; border: 1px solid black;">{{ $salary->overtime }}</td>
        <td style="padding: 10px; border: 1px solid black;">{{ $salary->totalsalary }}</td>         
    </tr>  
</table>
<form method="get" action="/">
    @csrf           
    <input type="submit" value="Back">
</form>
@endsection