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
            <th style="padding: 10px; border: 1px solid black;">ID</th>
            <th style="padding: 10px; border: 1px solid black;">Salary</th>
            <th style="padding: 10px; border: 1px solid black;">Fine </th>
            <th style="padding: 10px; border: 1px solid black;">Paid leave</th>
            <th style="padding: 10px; border: 1px solid black;">Annual leave</th>
            <th style="padding: 10px; border: 1px solid black;">without paid leave</th>
            <th style="padding: 10px; border: 1px solid black;">Overtime Day</th>
        </tr>
        <tr>
            <form action="/salarys/{{ $data->id }}}" method="post">
                @csrf 
                @method('PUT')
                <td style="padding: 10px; border: 1px solid black;"><input type="text" class="form-control" name="id" placeholder=""></td>
                <td style="padding: 10px; border: 1px solid black;"><input type="text" class="form-control" name="salary" placeholder=""></td>
                <td style="padding: 10px; border: 1px solid black;"><input type="text" class="form-control" name="fine" placeholder=""></td>
                <td style="padding: 10px; border: 1px solid black;"><input type="text" class="form-control" name="payleave" placeholder=""></td>
                <td style="padding: 10px; border: 1px solid black;"><input type="text" class="form-control" name="annualleave" placeholder=""></td>
                <td style="padding: 10px; border: 1px solid black;"><input type="text" class="form-control" name="withoutpaidleave" placeholder=""></td>
                <td style="padding: 10px; border: 1px solid black;"><input type="text" class="form-control" name="overtime" placeholder=""></td>
                <td><input type="submit"></td>
            </form>           
        </tr>  
</table>
<a href="/salarys" class="btn btn-primary">Back</a>