<?php
require_once ('dbconnection.php');

if (isset($_POST['insert_client'])) {
  if (empty($_POST['client_name']) OR empty($_POST['client_address'])) {
    echo '<script>alert("Fill the required rows in the table!")</script>';
  } else {

    $client_name = mysqli_real_escape_string($connection, $_POST['client_name']);
    $client_address = mysqli_real_escape_string($connection, $_POST['client_address']);
    $client_contact = mysqli_real_escape_string($connection, $_POST['client_contact']);
    $client_email = mysqli_real_escape_string($connection, $_POST['client_email']);
    

    $query = mysqli_query($connection, "SELECT * FROM client_info 
      WHERE client_name = '$client_name' AND client_address = '$client_address'");

    $rows = mysqli_num_rows($query);


    if ($rows == 1) {
      echo '<script>alert("The Client is already exist!")</script>';
    } else {

      $insert = "INSERT INTO client_info (client_name, client_address, client_contact, client_email, client_status) 
      VALUES ('$client_name', '$client_address', '$client_contact', '$client_email', 'active')";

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
	<title>Client</title>
</head>
<body>
	<div class="container">
    <h2>Add New Client</h2>
    <form method="POST">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody>
            <tr>
              <td>Client Name:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="client_name" placeholder=""></p>
                </div>
              </td>
            </tr> 
            <tr>
              <td>Address:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="client_address" placeholder=""></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Contact Number:
                <div class="form-group w-50">
                  <p><input class="form-control" type="number" name="client_contact" placeholder=""></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Email Address:
                <div class="form-group w-50">
                  <p><input class="form-control" type="email" name="client_email" ></p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="row">
        <div class="col text-center">
          <button class="btn btn-success btn-lg" name="insert_client"  type="submit">Add Client</button>
        </div>
      </div>
      </form>  
    </div>
</body>
</html>