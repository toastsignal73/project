<?php
include ('dbconnection.php');
include ('session.admin.php'); 
$getname = mysqli_query($connection, "SELECT * FROM admin_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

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
              echo '<script>alert("Successfully updated the Detachment")</script>';
              //echo("<script>window.location = 'admin.list.accounting.php';</script>");
            }
          mysqli_close($connection); 
        }
      }
    }
?>


?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add New Company</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet"href="https://fonts.googleapis.com/css?family=Helvetica">
  <link rel="stylesheet" type="text/css" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="css/admin.comp.css?v=<?php echo time();?>">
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
          Detachment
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
      
<main>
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
</main>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>