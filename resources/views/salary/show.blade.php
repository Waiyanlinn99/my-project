<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body style="background-color: skyblue; "> 
    <div class="d-flex justify-content-end align-items-center w-100">
    <img src="{{ asset('Images/logo from FB.jpg') }}"
        width="100"
        height="100"
        class="square-shaped">
  </div>  
    <table style="margin: 0 auto; border-collapse: collapse; color: black;">
        <tr>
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
            <td style="padding: 10px; border: 1px solid black;">{{ $data->salary }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $data->payrate }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $data->fine }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $data->payleave }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $data->annualleave }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $data->withoutpaidleave }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $data->overtime }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $data->totalsalary }}</td>            
        </tr>  
</table>
<a href="/salarys" class="btn btn-primary">Back</a>