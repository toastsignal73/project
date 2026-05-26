<?php 
require_once('dbconnection.php');

	$id = $_GET['id'];
	$query = mysqli_query($connection,"SELECT * FROM client_info WHERE client_number = '$id'");
  $data = mysqli_fetch_array($query);

	if (isset($_POST['insert_detachment'])) {
	  if (empty($_POST['client_number']) OR empty($_POST['detachment_name'])) {
	    echo '<script>alert("Fill the required rows in the table!")</script>';
	  } else {

	  	$client_number = mysqli_real_escape_string($connection, $_POST['client_number']);
	    $detachment_name = mysqli_real_escape_string($connection, $_POST['detachment_name']);
	    $detachment_address = mysqli_real_escape_string($connection, $_POST['detachment_address']);
	    $detachment_contact = mysqli_real_escape_string($connection, $_POST['detachment_contact']);
	    $detachment_email = mysqli_real_escape_string($connection, $_POST['detachment_email']);
	    

	    $query = mysqli_query($connection, "SELECT * FROM detachment_info 
	      WHERE client_number = '$client_number' AND 
	      detachment_name = '$detachment_name' AND 
	      detachment_address = '$detachment_address' AND 
	      detachment_contact = '$detachment_contact' AND 
	      detachment_email = '$detachment_email' ");

	    $rows = mysqli_num_rows($query);


	    if ($rows == 1) {
	      echo '<script>alert("The Detachment is already exist!")</script>';
	    } else {

	      $insert = "INSERT INTO detachment_info (client_number, detachment_name, detachment_address, detachment_contact, detachment_email, detachment_status) 
	      VALUES ('$client_number', '$detachment_name', '$detachment_address', '$detachment_contact', '$detachment_email', 'active')";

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
	<title>Detachment</title>
</head>
<body>
	<div class="container">
    <h2>Add New Detachment for <?php echo $data['client_name']; ?></h2>
    <form method="POST">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody>
            <tr>
              <td>Client Name:
                <div class="form-group">
                  <p>
                  	<select class="form-control" name="client_number">
	                	<option value="">Select Client...</option>
	                    <?php
	                      $querypos = "SELECT * FROM client_info WHERE client_number = '$id' ORDER BY client_name ASC";
	                      $resultpos = mysqli_query($connection, $querypos);
	                      if (mysqli_num_rows($resultpos) > 0) {
	                        while ($row = mysqli_fetch_assoc($resultpos)) {
	                          echo '<option value='.$row['client_number'].'>'.$row['client_name'].'</option>';
	                        }
	                      }
	                      ?>
	                </select>                  	
                  </p>
                </div>
              </td>
            </tr> 
            <tr>
              <td>Branch:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="detachment_name" placeholder=""></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Address:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="detachment_address" placeholder=""></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Contact Number:
                <div class="form-group w-50">
                  <p><input class="form-control" type="number" name="detachment_contact" placeholder=""></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Email Address:
                <div class="form-group w-50">
                  <p><input class="form-control" type="email" name="detachment_email" ></p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="row">
        <div class="col text-center">
          <button class="btn btn-success btn-lg" name="insert_detachment"  type="submit">Add Detachment</button>
        </div>
      </div>
      </form>  
    </div>

</body>
</html>