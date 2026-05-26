<?php 
require_once('dbconnection.php');

	$id = $_GET['id'];
  $query = mysqli_query($connection,"SELECT * FROM client_info WHERE client_number = '$id'");
  $data = mysqli_fetch_array($query);

  	if ($data == 0) {
      echo("<script>alert('Unable to fetch data')</script>");
      echo("<script>window.location = 'testclientlist.php';</script>");
    } else {
      if (isset($_POST['update_client'])) {
      	if (empty($_POST['client_name']) AND empty($_POST['client_address']) AND empty($_POST['client_contact']) AND empty($_POST['client_email'])) {
      		echo("<script>alert('Fill the required fields')</script>");
      	} else {
      		$client_name = mysqli_real_escape_string($connection, $_POST['client_name']);
		    $client_address = mysqli_real_escape_string($connection, $_POST['client_address']);
		    $client_contact = mysqli_real_escape_string($connection, $_POST['client_contact']);
		    $client_email = mysqli_real_escape_string($connection, $_POST['client_email']);

      		$sql = mysqli_query($connection, "UPDATE client_info SET 
      			client_name = '$client_name',
      			client_address = '$client_address',
      			client_contact = '$client_contact',
      			client_email = '$client_email'
	        	WHERE client_number = '$id'");

	        if(mysqli_query($connection, $sql)) {
	          echo '<script>alert("Error")</script>';
	          } else {
	            //recent activity
	            /*$time = date_default_timezone_set("Asia/Manila");
	            $timetoday = date("h:i:sa");
	            $datetoday = date("m/d/Y");

	            $queryrecent = "INSERT INTO recent_activity_info (id_number, act_date, act_time, act_info) 
	              VALUES ('$login_session', '$datetoday', '$timetoday', 'Unarchive the Accountant')";

	            mysqli_query($connection, $queryrecent);*/
	            echo '<script>alert("Successfully updated the Client info")</script>';
	            //echo("<script>window.location = 'admin.list.accounting.php';</script>");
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
	<title>Edit Client</title>
</head>
<body>
	<div class="container">
    <h2>Edit Client - <?php echo $data['client_name'];?></h2>
    <form method="POST">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody>
            <tr>
              <td>Client Name:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="client_name" value="<?php echo $data['client_name'];?>" ></p>
                </div>
              </td>
            </tr> 
            <tr>
              <td>Address:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="client_address" value="<?php echo $data['client_address'];?>" ></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Contact Number:
                <div class="form-group w-50">
                  <p><input class="form-control" type="number" name="client_contact" value="<?php echo $data['client_contact'];?>" ></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Email Address:
                <div class="form-group w-50">
                  <p><input class="form-control" type="email" name="client_email" value="<?php echo $data['client_email'];?>" ></p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="row">
        <div class="col text-center">
          <button class="btn btn-success btn-lg" name="update_client"  type="submit">Update Client</button>
        </div>
      </div>
      </form>  
    </div>
</body>
</html>