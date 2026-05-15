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
        <th style="padding: 10px; border: 1px solid black;">Total Reduction</th>
        <th style="padding: 10px; border: 1px solid black;">Total Salary</th>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid black;">{{ $salary->salary }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $salary->payrate }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $salary->fine }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $salary->payleave }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $salary->annualleave }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $salary->withoutpaidleave }}</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $salary->overtime }}</td>
            <td style="padding: 10px; border: 1px solid black;">-</td>
            <td style="padding: 10px; border: 1px solid black;">{{ $salary->totalsalary }}</td>            
        </tr>  
</table>
<p>In this explaination, we assumed the working day as 20 days and the daily pay rate is <b>Salary/working day</b>.
So, the daily pay rate is {{ $salary->salary }}/2 = {{ $salary->payrate }} .</p>
<p>Fine means the salary reduction due to <b>late check-in , early check-out and without pay leave</b>. Fine for check-in/out will start over 3 times.
    For example, your total late check-in and early check-out time is 4 times. It defines as 1 fine time and reduce the 50% of your daily payrate.
    <b>Without paid leave</b> will reduce the entire one day payrate.
</p>
<p>The overtime payrate is due to working at your holiday and you will get the 1.5 times of your daily payrate.</p>
<p><b>Paid leave and Annual leave</b> will not effect your salary.</p>
<a href="/salarys" class="btn btn-primary">Back</a>
</body> 