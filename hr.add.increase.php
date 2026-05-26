<?php
include ('dbconnection.php');
include ('session.hr.php'); 
$getname = mysqli_query($connection, "SELECT * FROM emp_hr_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

if (isset($_POST['submit'])) {
  if (empty($_POST['position']) AND empty($_POST['rate_per_hour'])) {
    echo '<script>alert("Fill the required rows in the table!")</script>';
  } else {

    $id_number = mysqli_real_escape_string($connection, $_POST['id_number']);
    $rate_per_hour = mysqli_real_escape_string($connection, $_POST['rate_per_hour']);


    $query = mysqli_query($connection, "SELECT * FROM position_info WHERE position = '$position'");

    $rows = mysqli_num_rows($query);

    if ($rows == 1) {
      echo '<script>alert("The Position is already existed!")</script>';
    } else {

      $insert = "INSERT INTO position_info ( 
      position,
      rate_per_hour
      ) 
      VALUES (
      '$position', 
      '$rate_per_hour'
      )";

      if (mysqli_query($connection, $insert)) {
        //recent activity
            $time = date_default_timezone_set("Asia/Manila");
            $timetoday = date("h:i:sa");
            $datetoday = date("m/d/Y");

            $queryrecent = "INSERT INTO recent_activity_info (id_number, act_date, act_time, act_info) 
              VALUES ('$login_session', '$datetoday', '$timetoday', 'Added EMP Position into the database')";

            mysqli_query($connection, $queryrecent);
        echo '<script>alert("Successfully added into the database")</script>';
        echo("<script>window.location = 'hr.position.list.php';</script>");
      } else {
        echo '<script>alert("Error adding into the database")</script>';
        echo("<script>window.location = 'hr.add.position.php';</script>");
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
	<title>Add New Increase</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet"href="https://fonts.googleapis.com/css?family=Helvetica">
  <link rel="stylesheet" type="text/css" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="css/admin.add.hr.css?v=<?php echo time();?>">
</head>
<body>
  <input type="checkbox" id ="nav-toggle">
    <div class="sidebar">
      <div class="sidebar-brand">
        <h2><span class="lab la-accusoft"> Emp Security Agency</span></h2>

      </div>
      <div class ="sidebar-menu">
        <ul>
          <h3>
            <a href="hr.home.php" class="active"><span class="las la-igloo"></span><span>Dashboard</span></a>
          </h3>
          <h3>
            <a href=""><span class="las la-clipboard"></span><span>Manage</span></a>
          </h3>
          <li><a href ="hr.employee.list.php"><span style="font-size: 17px;">Employee</span></a></li>
          <li><a href ="hr.list.detachment.php"><span style="font-size: 17px;">Detachment</span></a></li>
          <li><a href ="hr.position.list.php"><span style="font-size: 17px;">Position</span></a></li>
          <li><a href ="hr.list.salary.increase.php"><span style="font-size: 17px;">Salary Increase</span></a></li>
          <h3>
            <a href=""><span class="la la-wrench"></span><span>Reports</span></a>
          </h3>
          <li><a href ="hr.view.attendance.php"><span style="font-size: 17px;">View Attendance</span></a></li>
          <h3>
            <a href=""><span class="la la-wrench"></span><span>User Accounts</span></a>
          </h3>
          <li><a href ="hr.edit.profile.php"><span style="font-size: 17px;">Edit Profile</span></a></li>
          <h3>
            <a href="logout.php"><span class="las la-user-circle"></span><span>Logout</span></a>
          </h3>
        </ul>
      </div>
    </div>

    <div class="main-content">
      <header>
        <h3>
          <label for="nav-toggle">
            <span class="las la-bars"></span> 
          Increase
        </h3>

        <div class ="user-wrapper">
          <?php
            if ($displayname['image'] == 1) { 
              echo "<img src='images/".$displayname['image']."' width='40px' height='40p' alt=''>";
            } else {
              echo '<img src="img/emp_defaults/user.png" width="40px" height="40px" alt="">';
            }
          ?>
          <div>
            <h4><?php echo $displayname['firstname']; echo " ";;echo $displayname['lastname']; ?></h4>
            <small>Human Resources</small>
          </div>
        </div>
      </header>


<main>

	<div class="container">
    <!-- Button to Open the Modal -->
    <div class="button-wrapper">
    

      </div>

    <!-- The Modal -->
    <div class="modal" id="myModal">
      <div class="modal-dialog">
        <div class="modal-content">

          <!-- Modal Header -->
          <div class="modal-header">
            <h4 class="modal-title">Import CSV file</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>

          <!-- Modal body -->
          <div class="modal-body">
            Attach here 
          </div>

          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Upload</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          </div>

        </div>
      </div>
    </div> 
    <h2>Add New Increase</h2>
    <div class="container">  
      <form method="POST">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody>
            <tr>
              <td>ID:
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="id_number" min="0"></p>
                </div>
              </td>
            </tr>
             <tr>
              <td>Rate Per Day:
                <div class="form-group w-25">
                  <p><input class="form-control" type="number" name="rate_per_hour" min="0"></p>
                </div>
              </td>
            </tr>  
            <tr>
              <td>Rate Per Day:
                <div class="form-group w-25">
                  <p><input class="form-control" type="number" name="rate_per_hour" min="0"></p>
                </div>
              </td>
            </tr>  
            <tr>
              <td>Amount Increase Per Day:
                <div class="form-group w-25">
                  <p><input class="form-control" type="number" name="rate_per_hour" min="0"></p>
                </div>
              </td>
            </tr> 
            <tr>
              <td>Others:
                <div class="form-group w-25">
                  <p><input class="form-control" type="number" name="rate_per_hour" min="0"></p>
                </div>
              </td>
            </tr>   
            
          </tbody>
        </table>
        <div class="row">
        <div class="col text-center">
          <button class="btn btn-success btn-lg" name="submit"  type="submit">Add Position</button>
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