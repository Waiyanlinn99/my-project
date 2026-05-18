<form method="post" action="/salarys">
    @csrf
    <div class="form-group">
      <label for="EmployeeCode">Enter Employee ID</label>
      <input type="text" class="form-control" name="id" placeholder="">
    </div>
    <div class="form-group">
      <label for="EmployeeCode">Enter salary</label>
      <input type="text" class="form-control" name="salary" placeholder="">
    </div>
    <div class="form-group">
      <label for="EmployeeCode">Enter fine count</label>
      <input type="text" class="form-control" name="fine" placeholder="">
    </div>
    <div class="form-group">
      <label for="EmployeeCode">Enter Without paid leave count</label>
      <input type="text" class="form-control" name="withoutpaidleave" placeholder="">
    </div>
    <div class="form-group">
      <label for="EmployeeCode">Enter Overtime</label>
      <input type="text" class="form-control" name="overtime" placeholder="">
    </div>
    <button>Submit</button>
  </form>