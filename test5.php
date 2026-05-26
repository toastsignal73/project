<?php
include ("dbconnection.php");
if (isset($_POST['submit'])) {
  if (empty($_POST['id_number'])) {
    echo '<script>alert("Fill the required rows in the table!")</script>';
  } else {

    $id_number = mysqli_real_escape_string($connection, $_POST['id_number']);
    $days_late = mysqli_real_escape_string($connection, $_POST['days_late']);
    $days_absent = mysqli_real_escape_string($connection, $_POST['days_absent']);
    $days_present = mysqli_real_escape_string($connection, $_POST['days_present']);
    $date_start = mysqli_real_escape_string($connection, $_POST['date_start']);
    $date_end = mysqli_real_escape_string($connection, $_POST['date_end']);
   

    $query = mysqli_query($connection, "SELECT * FROM employee_attendance_info WHERE id_number = '$id_number' AND date_start = '$date_start' AND date_end = '$date_end'");
    $rows = mysqli_num_rows($query);

    if ($rows == 1) {
      echo '<script>alert("This Attendance is already existed")</script>';
    } else {
      $insert = "INSERT INTO employee_attendance_info (
      id_number, 
      days_late,
      days_absent,
      days_present,
      date_start,
      date_end
      ) 
      VALUES (
      '$id_number', 
      '$days_late',
      '$days_absent',
      '$days_present',
      '$date_start',
      '$date_end'
      )";

      if (mysqli_query($connection, $insert)) {
      	$last_id = mysqli_insert_id($connection);
      	$id_number = mysqli_real_escape_string($connection, $_POST['id_number']);
      	$days_present = mysqli_real_escape_string($connection, $_POST['days_present']);

      	$getdeduc = mysqli_query($connection, "SELECT * FROM employee_deduction_info WHERE id_number = '$id_number'");
      	$getrate = mysqli_query ($connection, "SELECT * FROM employee_info 
      		INNER JOIN position_info ON employee_info.pos_id = position_info.pos_id
      		WHERE employee_info.id_number = '$id_number'");

      	$fetchdeduc = mysqli_fetch_array($getdeduc);
    	$fetchrate = mysqli_fetch_array($getrate);

    	$get_deduction_number = $fetchdeduc['deduction_number'];
      	$get_deduction_amount = $fetchdeduc['amount'];
      	$get_rate_per_hour = $fetchrate['rate_per_hour'];

      	$calculate_cut_off = $days_present * $get_rate_per_hour;
      	$calculate_net_pay = $calculate_cut_off - $get_deduction_amount;

      	$display_deduction_number = mysqli_real_escape_string($connection, $get_deduction_number);
      	$display_cut_off = mysqli_real_escape_string($connection, $calculate_cut_off);
      	$display_net_pay = mysqli_real_escape_string($connection, $calculate_net_pay);

      	$insertpayroll = "INSERT INTO employee_payroll_info (id_number, attendance_number, deduction_number, cut_off_salary, net_pay) 
      	VALUES ('$id_number', '$last_id', '$display_deduction_number', '$display_cut_off', '$display_net_pay')";

      	mysqli_query($connection, $insertpayroll);
        echo 'ok';
        //echo("<script>window.location = 'staff.list.attendance.php';</script>");
      } else {
        echo 'error';
        //echo("<script>window.location = 'staff.add.attendance.php';</script>");
      }
    mysqli_close($connection);
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Add Employee Attendance</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet"href="https://fonts.googleapis.com/css?family=Helvetica">
  <link rel="stylesheet" type="text/css" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="css/admin.add.hr.css?v=<?php echo time();?>">
</head>
<body>
  <input type="checkbox" id ="nav-toggle">


    <div class="main-content">


<main>

	
    <h2>Add Attendance</h2>
    <div class="container">  
      <form method="POST">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody>
            <tr>
              <td>ID Number:
                <div class="form-group w-25">
                  <p><input class="form-control" type="number" name="id_number" min="0" placeholder="123456..." ></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Days Late:
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="days_late" min="0"></p>
                </div>
              </td>
            </tr>              
            <tr>
              <td>Days Absent:
                <div class="form-group w-25">
                  <p><input class="form-control" type="number" name="days_absent" min="0"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Days Present:
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="days_present" min="0"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Scope Date(EX: march 15 to march 30):
                <div class="form-group w-25">From:
                  <p><input class="form-control" type="date" name="date_start"></p>To:
                  <p><input class="form-control" type="date" name="date_end"></p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="row">
        <div class="col text-center">
          <button class="btn btn-success btn-lg" name="submit"  type="submit">Add Record</button>
        </div>
      </div>
      </form>       
    </div>
  </main>
    

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>