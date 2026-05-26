<?php
require_once('dbconnection.php'); 
	$id = $_GET['id'];
  $query = mysqli_query($connection,"SELECT * FROM detachment_info WHERE detachment_number = '$id'");
  $data = mysqli_fetch_array($query);

  	if ($data == 0) {
      echo("<script>alert('Unable to fetch data')</script>");
      echo("<script>window.location = 'testdetachmentlist.php';</script>");
    } else {
      if (isset($_POST['update_detachment'])) {
      	if (empty($_POST['detachment_name']) AND empty($_POST['detachment_address']) AND empty($_POST['detachment_contact']) AND empty($_POST['detachment_email'])) {
      		echo("<script>alert('Fill the required fields')</script>");
      	} else {
      		$detachment_name = mysqli_real_escape_string($connection, $_POST['detachment_name']);
		    $detachment_address = mysqli_real_escape_string($connection, $_POST['detachment_address']);
		    $detachment_contact = mysqli_real_escape_string($connection, $_POST['detachment_contact']);
		    $detachment_email = mysqli_real_escape_string($connection, $_POST['detachment_email']);

      		$sql = mysqli_query($connection, "UPDATE detachment_info SET 
      			detachment_name = '$detachment_name',
      			detachment_address = '$detachment_address',
      			detachment_contact = '$detachment_contact',
      			detachment_email = '$detachment_email'
	        	WHERE detachment_number = '$id'");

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
	<title>Edit Detachment</title>
</head>
<body>
	<div class="container">
    <h2>Edit Detachment - <?php echo $data['detachment_name']; ?></h2>
    <form method="POST">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody>
            <tr>
              <td>Branch:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="detachment_name" value="<?php echo $data['detachment_name'];?>"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Address:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="detachment_address" value="<?php echo $data['detachment_address'];?>"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Contact Number:
                <div class="form-group w-50">
                  <p><input class="form-control" type="number" name="detachment_contact" value="<?php echo $data['detachment_contact'];?>"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Email Address:
                <div class="form-group w-50">
                  <p><input class="form-control" type="email" name="detachment_email" value="<?php echo $data['detachment_email'];?>"></p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="row">
        <div class="col text-center">
          <button class="btn btn-success btn-lg" name="update_detachment"  type="submit">Update Detachment</button>
        </div>
      </div>
      </form>  
    </div>

</body>
</html>