<?php
include ('dbconnection.php');
include ('session.admin.php'); 
$getname = mysqli_query($connection, "SELECT * FROM admin_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

	$id = $_GET['id'];
    $query = mysqli_query($connection,"SELECT * FROM admin_info WHERE id_number='$id'");
    $data = mysqli_fetch_array($query);

    if ($data == 0) {
      echo("<script>alert('Unable to fetch data')</script>");
      echo("<script>window.location = 'admin.list.admin.php';</script>");
    } elseif ($data['status'] == 'active') {
      echo("<script>alert('This account has been unarchive!')</script>");
      echo("<script>window.location = 'admin.list.admin.php';</script>");
    } elseif ($data['id_number'] == $login_session) {
      echo("<script>alert('You cannot unarchive your own profile!')</script>");
      echo("<script>window.location = 'admin.list.admin.php';</script>");
    } else {
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
      
        $sql = mysqli_query($connection, "UPDATE admin_info SET status = 'active' 
        WHERE id_number = '$id'");

        if(mysqli_query($connection, $sql)) {
          echo '<script>alert("Error")</script>';
          } else {
            //recent activity
            $time = date_default_timezone_set("Asia/Manila");
            $timetoday = date("h:i:sa");
            $datetoday = date("m/d/Y");

            $queryrecent = "INSERT INTO recent_activity_info (id_number, act_date, act_time, act_info) 
              VALUES ('$login_session', '$datetoday', '$timetoday', 'Unarchive an Admin')";

            mysqli_query($connection, $queryrecent);
            echo '<script>alert("Successfully unarchive the admin")</script>';
            echo("<script>window.location = 'admin.list.admin.php';</script>");
          }
        mysqli_close($connection); 
      }
    }

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Unlock</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet"href="https://fonts.googleapis.com/css?family=Helvetica">
  <link rel="stylesheet" type="text/css" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="css/admin.add.hr.css?v=<?php echo time();?>">
</head>
<body><input type="checkbox" id ="nav-toggle">
    <div class="sidebar">
      <div class="sidebar-brand">
        <h2><span class="lab la-accusoft"> Emp Security Agency</span></h2>

      </div>
      <div class ="sidebar-menu">
        <ul>
          <h3>
            <a href="admin.home.php" class="active"><span class="las la-igloo"></span><span>Dashboard</span></a>
          </h3>
          <h3>
            <a href=""><span class="las la-clipboard"></span><span>Manage</span></a>
          </h3>
          <li><a href ="admin.list.company.php"><span style="font-size: 17px;">Clients</span></a></li>
          <li><a href ="admin.list.employee.php"><span style="font-size: 17px;">Employee</span></a></li>
          <li><a href ="admin.list.holidays.php"><span style="font-size: 17px;">Calendar</span></a></li>
          <li><a href ="admin.add.detachment.cutoff.php"><span style="font-size: 17px;">Detachment Cut-off Date</span></a></li>
          
          <h3>
            <a href=""><span class="la la-wrench"></span><span>User Accounts</span></a>
          </h3>
          <li><a href ="admin.list.staff.php"><span style="font-size: 17px;">Staff</span></a></li>
          <li><a href ="admin.list.admin.php"><span style="font-size: 17px;">Admin</span></a></li>
          <li><a href ="admin.list.accounting.php"><span style="font-size: 17px;">Accounting</span></a></li>
          <li><a href ="admin.list.hr.php"><span style="font-size: 17px;">Human Resources</span></a></li>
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
          Unarchive Admin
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
            <small>Admin</small>
          </div>
        </div>
</header>

  <div class="container">
  

      <h2>Lock Account</h2>
      <h4>Lock Account</h4>
        <form method="POST">
            <div><p>ID Number:</p>
              <div class="form-group w-25">
                  <p><input class="form-control" type="number" name="spec_id" readonly="" value="<?php echo $data['id_number'] ?>"></p>
              </div>
            </div>

  <button type="button" class="btn btn-danger btn-lg" data-toggle="modal" data-target="#myModal">Unlock Account</button>
  <div id="myModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <p>Are you sure you want to unlock <?php echo $data['id_number'] ?>.</p>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-warning">Yes</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
            </div>
        </div>
      </div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>