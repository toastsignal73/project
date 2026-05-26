<?php
include ('dbconnection.php');
include ('session.staff.php'); 
$getname = mysqli_query($connection, "SELECT * FROM emp_staff_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

    $id = $_GET['id'];
    $query = mysqli_query($connection,"SELECT * FROM employee_attendance_info WHERE attendance_number='$id'");
    $data = mysqli_fetch_array($query);

    if ($data == 0) {
      echo("<script>alert('Unable to fetch data')</script>");
      echo("<script>window.location = 'staff.list.attendance.php';</script>");
    } else {
      if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $days_late = mysqli_escape_string($connection, $_POST['days_late']);
        $days_absent = mysqli_escape_string($connection, $_POST['days_absent']);
        $days_present = mysqli_escape_string($connection, $_POST['days_present']);
        $date_start = mysqli_escape_string($connection, $_POST['date_start']);
        $date_end = mysqli_escape_string($connection, $_POST['date_end']);
      
        $sql = mysqli_query($connection, "UPDATE employee_attendance_info SET 
          days_late = '$days_late', 
          days_absent = '$days_absent', 
          days_present = '$days_present', 
          date_start = '$date_start',
          date_end = '$date_end'
        WHERE attendance_number = '$id'");

        if(mysqli_query($connection, $sql)) {
          echo '<script>alert("Error")</script>';
          } else {
            //recent activity
            $time = date_default_timezone_set("Asia/Manila");
            $timetoday = date("h:i:sa");
            $datetoday = date("m/d/Y");

            $queryrecent = "INSERT INTO recent_activity_info (id_number, act_date, act_time, act_info) 
              VALUES ('$login_session', '$datetoday', '$timetoday', 'Edited an Employee attendance')";

            mysqli_query($connection, $queryrecent);
            echo '<script>alert("Successfully edited the employee attendance")</script>';
            echo("<script>window.location = 'staff.list.attendance.php';</script>");
          }
        mysqli_close($connection); 
      }
    }


?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Edit Employee Attendance</title>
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
            <a href="staff.home.php" class="active"><span class="las la-igloo"></span><span>Dashboard</span></a>
          </h3>
          <h3>
            <a href=""><span class="las la-clipboard"></span><span>Reports</span></a>
          </h3>
          <li>
            <a href ="staff.list.attendance.php"><span style="font-size: 17px;">Attendance</span></a>
          </li>
          
          <h3>
            <a href=""><span class="la la-wrench"></span><span>User Accounts</span></a>
          </h3>
          <li><a href ="staff.edit.profile.php"><span style="font-size: 17px;">Edit Profile</span></a></li>
          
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
          Attendance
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
            <small>Staff</small>
          </div>
        </div>
      </header>


<main>
    <h2>Edit Attendance</h2>
    <div class="container">  
      <form method="POST">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody>
            <tr>
              <td>Days Present:
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="days_present" min="0" value="<?php echo $data['days_present']; ?>"></p>
                </div>
              </td>
            </tr>              
            <tr>
              <td>Days Absent:
                <div class="form-group w-25">
                  <p><input class="form-control" type="number" name="days_absent" min="0" value="<?php echo $data['days_absent']; ?>"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Day or Night:
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="day_or_night" min="0" value="<?php echo $data['day_or_night']; ?>"></p>
                </div>
              </td>
            </tr>
             <tr>
              <td>Over Time (total hours):
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="over_time_hours" min="0" value="<?php echo $data['over_time_hours']; ?>"></p>
                </div>
              </td>
            </tr>
            <tr>
            <tr>
              <td>Regular Holidays(days):
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="regular_holidays" min="0" value="<?php echo $data['regular_holidays']; ?>"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Special Holidays(days):
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="special_holidays" min="0" value="<?php echo $data['special_holidays']; ?>"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Scope Date(EX: march 15 to march 30):
                <div class="form-group w-25">From:
                  <p><input class="form-control" type="date" name="date_start" value="<?php echo date('Y-m-d',strtotime($data["date_start"])) ?>"></p>To:
                  <p><input class="form-control" type="date" name="date_end" value="<?php echo $data['date_end']; ?>"></p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="row">
        <div class="col text-center">
          <button class="btn btn-success btn-lg" name="submit"  type="submit">Update Record</button>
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