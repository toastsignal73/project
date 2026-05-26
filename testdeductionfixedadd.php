<?php 
require_once('dbconnection.php');

	if (isset($_POST['insert_deduction'])) {
	  if (empty($_POST['sss_premium']) OR empty($_POST['hdmf']) OR empty($_POST['phil_health'])) {
	    echo '<script>alert("Fill the required rows in the table!")</script>';
	  } else {

	  	$sss_premium = mysqli_real_escape_string($connection, $_POST['sss_premium']);
	    $hdmf = mysqli_real_escape_string($connection, $_POST['hdmf']);
	    $phil_health = mysqli_real_escape_string($connection, $_POST['phil_health']);
	    $date_start = mysqli_real_escape_string($connection, $_POST['date_start']);
	    $date_end = mysqli_real_escape_string($connection, $_POST['date_end']);	    

	    $query = mysqli_query($connection, "SELECT * FROM emp_deduction_info 
	      WHERE sss_premium = '$sss_premium' AND 
	      hdmf = '$hdmf' AND 
	      phil_health = '$phil_health' AND 
	      date_start = '$date_start' AND 
	      date_end = '$date_end' ");

	    $rows = mysqli_num_rows($query);


	    if ($rows == 1) {
	      echo '<script>alert("The Deduction is already exist!")</script>';
	    } else {

	      $insert = "INSERT INTO emp_deduction_info (sss_premium, hdmf, phil_health, date_start, date_end, deduction_status) 
	      VALUES ('$sss_premium', '$hdmf', '$phil_health', '$date_start', '$date_end', 'active')";

	      if (mysqli_query($connection, $insert)) {
	        //recent activity
	            /*$time = date_default_timezone_set("Asia/Manila");
	            $timetoday = date("h:i:sa");
	            $datetoday = date("m/d/Y");

	            $queryrecent = "INSERT INTO recent_activity_info (id_number, act_date, act_time, act_info) 
	              VALUES ('$login_session', '$datetoday', '$timetoday', 'Added new Company into the database')";

	            mysqli_query($connection, $queryrecent);*/
	        echo '<script>alert("Successfully added into the database")</script>';
	        //echo("<script>window.location = 'admin.list.company.php';</script>");
	      } else {
	        echo '<script>alert("Error adding into the database")</script>';
	        //echo("<script>window.location = 'admin.add.company.php';</script>");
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
	<title>Deductions</title>
</head>
<body>
	<div class="container">
    <h2>Deductions</h2>
    <form method="POST">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody> 
            <tr>
              <td>SSS:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="sss_premium" placeholder=""></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>HDMF:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="hdmf" placeholder=""></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>PHIL HEALTH:
                <div class="form-group w-50">
                  <p><input class="form-control" type="number" name="phil_health" placeholder=""></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>DATE:
                <div class="form-group w-50">
                  <p><input class="form-control" type="date" name="date_start"></p>
                </div>
                <div class="form-group w-50">
                  <p><input class="form-control" type="date" name="date_end"></p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="row">
        <div class="col text-center">
          <button class="btn btn-success btn-lg" name="insert_deduction"  type="submit">Add Deduction</button>
        </div>
      </div>
      </form>  
    </div>


</body>
</html>