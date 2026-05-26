<?php
include ('dbconnection.php');
include ('session.hr.php'); 
$currentyear = date("Y");
$currentmonth = date("F");
$getname = mysqli_query($connection, "SELECT * FROM emp_hr_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>View Employee Attendance</title>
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
          <li><a href ="hr.employee.list.php"><span style="font-size: 17px;">Security Personnel</span></a></li>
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
            <small>Human Resources</small>
          </div>
        </div>
      </header>


<main>
<div class="container">  
          <form method="POST">
            <div class="input-group">
              <div class="form-group w-25">
                <p>
                  <select class="form-control" name="monthtarget">
                    <option value="<?php echo $currentmonth; ?>"><?php echo $currentmonth; ?></option>
                    <option value="January">January</option>
                    <option value="February">February</option>
                    <option value="March">March</option>
                    <option value="April">April</option>
                    <option value="May">May</option>
                    <option value="June">June</option>
                    <option value="July">July</option>
                    <option value="August">August</option>
                    <option value="September">September</option>
                    <option value="October">October</option>
                    <option value="November">November</option>
                    <option value="December">December</option>
                  </select>
                </p>
              </div>
              <div class="form-group  mx-2 w-25">          
                <p>
                  <input type="number" class="form-control" onfocus="this.value=''" value="<?php echo $currentyear; ?>" name="yeartarget" placeholder="Year...">
                </p>
              </div>
              <div class="form-group  mx-2 w-25">          
                <p>
                  <input type="number" class="form-control" name="id_number" placeholder="Enter Employee ID Number">
                </p>
              </div>
              <div class="form-group mx-2 w-25">          
                <p>
                  <button class="btn btn-success btn-md" name="target_employee" type="submit">Preview</button>
                </p>
              </div>   
          </form> 


        
        <?php 
        if (isset($_POST['target_employee'])) {
          if (empty($_POST['id_number'])) {
            echo "fill";
          } else {
            $emplo_id = $_POST['id_number'];
            $month = $_POST['monthtarget'];
            $year = $_POST['yeartarget'];
            $id_number_pre = mysqli_real_escape_string($connection, $emplo_id);
            $search_this = mysqli_query($connection,"SELECT * FROM employee_attendance_info_per_day 
              INNER JOIN employee_info ON employee_attendance_info_per_day.id_number = employee_info.id_number
              INNER JOIN employee_detachment_info ON employee_info.id_number = employee_detachment_info.id_number
              INNER JOIN company_info ON employee_detachment_info.company_number = company_info.company_number
              INNER JOIN calendar ON employee_attendance_info_per_day.cal_no = calendar.cal_no
              WHERE employee_attendance_info_per_day.id_number = '$id_number_pre' AND calendar.month = '$month' AND calendar.year = '$year'");
            $check_this = mysqli_num_rows($search_this);
            $display = mysqli_fetch_assoc($search_this);

            if ($check_this == 0) {
              echo "no data";
            } else {
              $ses_sql = mysqli_query($connection, "SELECT * FROM employee_attendance_info_per_day 
                INNER JOIN calendar ON employee_attendance_info_per_day.cal_no = calendar.cal_no
                WHERE employee_attendance_info_per_day.id_number = '$emplo_id' 
                AND calendar.month = '$month'
                AND calendar.year = '$year'
                ORDER BY calendar.dateday ASC");
              echo '<h2>'.'Attendance Report'.'</h2>';
              echo '<input class="form-control" type="hidden" name="id_number" value="'.$display['id_number'].'">';
              echo 'ID Number: ' . $display['id_number'].'<br>';
              echo 'Name: ' . $display['lastname'] . ', '. $display['firstname'].'<br>';
              echo 'Detachment: ' . $display['company_name'].'<br>';

              echo '<table id="myTable" class="table table-hover table-bordered">';
                echo '<thead>';
                  echo '<tr>';
                    echo '<td>'.'Date'.'</td>';
                    echo '<td>'.'Day'.'</td>';
                    echo '<td>'.'Type'.'</td>';
                    echo '<td>'.'Day/Night'.'</td>';
                    echo '<td>'.'Over Time'.'</td>';
                    echo '<td>'.'Attendance'.'</td>';
                  echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                  if ($check_this!=0) {
                    while ($row = mysqli_fetch_assoc($ses_sql)) {
                      echo '<tr>';
                        echo '<td>';
                          echo $row['month'] . ' ';
                          echo $row['dateday'] . ' ';
                          echo $row['year'] . ' ';
                        echo '</td>';

                        echo '<td>';
                          echo $row['sched_day'] . ' ';
                        echo '</td>';

                        echo '<td>';
                          if ($row['type_of_day'] == 'normal_day') {
                            echo 'Normal Day'. ' ';
                          } elseif ($row['type_of_day'] == 'regular_holiday') {
                            echo 'Regular Holiday'. ' ';
                          } elseif ($row['type_of_day'] == 'special_holiday') {
                            echo 'Special Holiday'. ' ';
                          }
                        echo '</td>';

                        echo '<td>';
                          echo $row['day_or_night'] . ' ';
                        echo '</td>';

                        echo '<td>';
                          echo $row['ot_hours'] . ' ';
                        echo '</td>';

                        echo '<td>';
                          echo $row['attendance_type'] . ' ';
                        echo '</td>';

                      echo '</tr>';
                    }
                  }
                echo '</tbody>';
              echo '</table>';


            }

          }  
        } 
        ?>


    

        
       

             
    </div>
  </main>
    

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>