@extends('layout')

@section('layout')
    <a href="\">Back</a>
    <table style="margin: 0 auto; border-collapse: collapse; color: black;">
        <tr>
        <th style="padding: 10px; border: 1px solid black;">Employee ID</th>
        <th style="padding: 10px; border: 1px solid black;">Name</th>
        <th style="padding: 10px; border: 1px solid black;">Password</th>
        <th style="padding: 10px; border: 1px solid black;">Role</th>
        <th style="padding: 10px; border: 1px solid black;"></th>
        </tr>
        @foreach ($data as $info)
            <tr>
                <td style="padding: 10px; border: 1px solid black;">{{ $info->id }}</td>
                <td style="padding: 10px; border: 1px solid black;">{{ $info->name }}</td>
                <td style="padding: 10px; border: 1px solid black;">{{ $info->password }}</td>
                <td style="padding: 10px; border: 1px solid black;">{{ $info->role }}</td>
                <td style="padding: 10px; border: 1px solid black;"><a href="employees/{{ $info->id }}" class="btn btn-primary">View</a>
                    <a href="employees/{{ $info->id }}/edit" class="btn btn-warning">Edit</a> 
                    <form method="post" action="employees/{{ $info->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" >Del</button></form>
                </td>
            </tr>  
        @endforeach
            <tr>
            <td style="padding: 10px; border: 1px solid black;"><a href="employees/create">Create Account</a></td>
            <td style="padding: 10px; border: 1px solid black;"><a href="/salarys">Check Salary</a></td>
            <td style="padding: 10px; border: 1px solid black;">
            <form action="/checkin" method="post">
                @csrf
                <button>CheckIn</button>
            </form>
            </td>
            <td style="padding: 10px; border: 1px solid black;">
            <form action="/checkout" method="post">
                @csrf
                <button>Checkout</button>
            </form>
            </td>

            </tr>
    </table>
@endsection