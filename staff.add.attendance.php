<?php
include ('dbconnection.php');
include ('session.staff.php'); 
$currentyear = date("Y");
$currentmonth = date("F");
$getname = mysqli_query($connection, "SELECT * FROM emp_staff_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

  if (isset($_POST['Q1submit'])) {
    $count1 = mysqli_real_escape_string($connection, $_POST['start']);
    $count = mysqli_real_escape_string($connection, $_POST['end']);
      for ($i = $count1; $i <= $count ; $i++) { 
        if (empty($_POST[''.$i.'detachment_cutoff_number']) 
          OR empty($_POST[''.$i.'id_number']) 
          OR empty($_POST[''.$i.'day_or_night']) 
          OR empty($_POST[''.$i.'attendance_type'])) {
          echo '<script>alert("Answer all the required fields!")</script>';
        } else {
          $detachment_cutoff_number = mysqli_real_escape_string($connection, $_POST[$i.'detachment_cutoff_number']);
          $id_number = mysqli_real_escape_string($connection, $_POST[$i.'id_number']);
          $day_or_night = mysqli_real_escape_string($connection, $_POST[$i.'day_or_night']);
          $ot_hours = mysqli_real_escape_string($connection, $_POST[$i.'ot_hours']);
          $attendance_type = mysqli_real_escape_string($connection, $_POST[$i.'attendance_type']);

          $query = mysqli_query($connection, "SELECT * FROM employee_attendance_info_per_day WHERE detachment_cutoff_number = '$detachment_cutoff_number' AND id_number = '$id_number'");
          $rows = mysqli_num_rows($query);
        }
      }
          if ($rows == 1 ) {
            echo '<script>alert("The Attendance and ID Number you selected is already existed.")</script>';
          } else {
            $count1s = mysqli_real_escape_string($connection, $_POST['start']);
            $counts = mysqli_real_escape_string($connection, $_POST['end']);
            for ($i = $count1s; $i <= $counts ; $i++) { 
              $detachment_cutoff_number1 = mysqli_real_escape_string($connection, $_POST[$i.'detachment_cutoff_number']);
              $id_number1 = mysqli_real_escape_string($connection, $_POST[$i.'id_number']);
              $day_or_night1 = mysqli_real_escape_string($connection, $_POST[$i.'day_or_night']);
              $ot_hours1 = mysqli_real_escape_string($connection, $_POST[$i.'ot_hours']);
              $attendance_type1 = mysqli_real_escape_string($connection, $_POST[$i.'attendance_type']);

              $insert_att = "INSERT INTO employee_attendance_info_per_day (detachment_cutoff_number, id_number, day_or_night, ot_hours, attendance_type) VALUES ('$detachment_cutoff_number1', '$id_number1', '$day_or_night1', '$ot_hours1', '$attendance_type1')";

              mysqli_query($connection, $insert_att);
            }
          echo '<script>alert("Successfuly inserted the Attendace to the employee.")</script>';
          mysqli_close($connection);
          }

    } else if (isset($_POST['Q2submit'])) {
    $count1 = mysqli_real_escape_string($connection, $_POST['start1']);
    $count = mysqli_real_escape_string($connection, $_POST['end1']);
      for ($i = $count1; $i <= $count ; $i++) { 
        if (empty($_POST[''.$i.'detachment_cutoff_number']) 
          OR empty($_POST[''.$i.'id_number']) 
          OR empty($_POST[''.$i.'day_or_night']) 
          OR empty($_POST[''.$i.'attendance_type'])) {
          echo '<script>alert("Answer all the required fields!")</script>';
        } else {
          $detachment_cutoff_number = mysqli_real_escape_string($connection, $_POST[$i.'detachment_cutoff_number']);
          $id_number = mysqli_real_escape_string($connection, $_POST[$i.'id_number']);
          $day_or_night = mysqli_real_escape_string($connection, $_POST[$i.'day_or_night']);
          $ot_hours = mysqli_real_escape_string($connection, $_POST[$i.'ot_hours']);
          $attendance_type = mysqli_real_escape_string($connection, $_POST[$i.'attendance_type']);

          $query = mysqli_query($connection, "SELECT * FROM employee_attendance_info_per_day WHERE detachment_cutoff_number = '$detachment_cutoff_number' AND id_number = '$id_number'");
          $rows = mysqli_num_rows($query);
        }
      }
          if ($rows == 1 ) {
            echo '<script>alert("The Attendance and ID Number you selected is already existed.")</script>';
          } else {
            $count1s = mysqli_real_escape_string($connection, $_POST['start1']);
            $counts = mysqli_real_escape_string($connection, $_POST['end1']);
            for ($i = $count1s; $i <= $counts ; $i++) { 
              $detachment_cutoff_number1 = mysqli_real_escape_string($connection, $_POST[$i.'detachment_cutoff_number']);
              $id_number1 = mysqli_real_escape_string($connection, $_POST[$i.'id_number']);
              $day_or_night1 = mysqli_real_escape_string($connection, $_POST[$i.'day_or_night']);
              $ot_hours1 = mysqli_real_escape_string($connection, $_POST[$i.'ot_hours']);
              $attendance_type1 = mysqli_real_escape_string($connection, $_POST[$i.'attendance_type']);

              $insert_att = "INSERT INTO employee_attendance_info_per_day (detachment_cutoff_number, id_number, day_or_night, ot_hours, attendance_type) VALUES ('$detachment_cutoff_number1', '$id_number1', '$day_or_night1', '$ot_hours1', '$attendance_type1')";

              mysqli_query($connection, $insert_att);
            }
          echo '<script>alert("Successfuly inserted the Attendace to the employee.")</script>';
          mysqli_close($connection);
          }

    } 

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Add Employee Attendance</title>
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
    <div class="container">  
          <form method="POST">
            <div class="input-group">
              <div class="form-group w-25">      
                <p>
                  <input type="number" class="form-control" name="id_number_target" placeholder="Security Personnel ID">
                </p>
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
                <p>
                  <input type="number" class="form-control" onfocus="this.value=''" value="<?php echo $currentyear; ?>" name="yeartarget" placeholder="Year...">
                </p>
                <p>
                  <select class="form-control" name="quarter">
                    <option value="">Select Quarter Payment</option>
                    <option value="Q1">1st Quarter</option>
                    <option value="Q2">2nd Quarter</option>
                  </select>
                </p>
                <p>
                  <button class="btn btn-success btn-md" name="target_employee" type="submit">Preview Security Personnel</button>
                </p>
              </div>         
            </div>  
          </form> 


        <h2>Attendance Report</h2>
        <form method="POST">
        <?php 
        if (isset($_POST['target_employee'])) {
          if (empty($_POST['id_number_target']) OR 
            empty($_POST['monthtarget']) OR 
            empty($_POST['yeartarget']) OR 
            empty($_POST['quarter'])) {
            echo "fill";
          } else {

            $emplo_id = $_POST['id_number_target'];
            $month = $_POST['monthtarget'];
            $quarter = $_POST['quarter'];
            $year = $_POST['yeartarget'];
            $search_this = mysqli_query($connection,"SELECT * FROM employee_detachment_info 
              INNER JOIN employee_info ON employee_detachment_info.id_number = employee_info.id_number
              INNER JOIN detachment_info ON employee_detachment_info.detachment_number = detachment_info.detachment_number
              INNER JOIN client_info ON detachment_info.client_number = client_info.client_number
              WHERE employee_detachment_info.id_number = '$emplo_id'");
            $check_this = mysqli_num_rows($search_this);
            $display = mysqli_fetch_assoc($search_this);

            if ($check_this == 1) {
              echo '<input class="form-control" type="hidden" name="id_number" value="'.$display['id_number'].'">';
              echo 'ID Number: ' . $display['id_number'].'<br>';
              echo 'Name: ' . $display['lastname'] . ', '. $display['firstname'].'<br>';
              echo 'Comapany: ' . $display['client_name'].'<br>';
              echo 'Detachment: ' . $display['detachment_name'].'<br>';
              echo '<table class="table table-hover">';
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

                //FOR SECOND QUARTER ONLY
                if ($month == 'January') {
                  $targetmonth = 1;
                } elseif ($month == 'February') {
                  $targetmonth = 2;
                } elseif ($month == 'March') {
                  $targetmonth = 3;
                } elseif ($month == 'April') {
                  $targetmonth = 4;
                } elseif ($month == 'May') {
                  $targetmonth = 5;
                } elseif ($month == 'June') {
                  $targetmonth = 6;
                } elseif ($month == 'July') {
                  $targetmonth = 7;
                } elseif ($month == 'August') {
                  $targetmonth = 8;
                } elseif ($month == 'September') {
                  $targetmonth = 9;
                } elseif ($month == 'Octorber') {
                  $targetmonth = 10;
                } elseif ($month == 'November') {
                  $targetmonth = 11;
                } elseif ($month == 'December') {
                  $targetmonth = 12;
                }

                //Convert the selected month to INT
                $number = cal_days_in_month(CAL_GREGORIAN, $targetmonth, $year);

                if ($quarter == 'Q1') { //1st Quarter of Cut-off
                  $targetquarter = $month.$quarter;
                  $targetclientcutoff = $display['client_number'];
                    $query1 = mysqli_query($connection, "SELECT * FROM detachment_cut_off 
                      INNER JOIN calendar ON detachment_cut_off.cal_no = calendar.cal_no
                      WHERE 
                      detachment_cut_off.client_number = '$targetclientcutoff' AND
                      detachment_cut_off.quarter = '$targetquarter' AND 
                      calendar.month = '$month' AND 
                      calendar.year = '$year'
                      ORDER BY detachment_cut_off.cal_no ASC LIMIT 1
                      ");
                    $query2 = mysqli_query($connection, "SELECT * FROM detachment_cut_off 
                      INNER JOIN calendar ON detachment_cut_off.cal_no = calendar.cal_no
                      WHERE 
                      detachment_cut_off.client_number = '$targetclientcutoff' AND
                      detachment_cut_off.quarter = '$targetquarter' AND 
                      calendar.month = '$month' AND 
                      calendar.year = '$year'
                      ORDER BY detachment_cut_off.cal_no DESC LIMIT 1
                      ");
                    $rows = mysqli_num_rows($query1);
                    $row = mysqli_fetch_assoc($query1);
                    $rows2 = mysqli_num_rows($query2);
                    $row2 = mysqli_fetch_assoc($query2);

                    if ($rows != 0 AND $rows2 != 0) {
                      echo '<input class="form-control" type="hidden" name="detachment_cut_off_number" value="'.$row['detachment_cutoff_number'].'">';
                      $startloop = $row['detachment_cutoff_number'];
                      echo '<input class="form-control" type="hidden" name="detachment_cut_off_number" value="'.$row2['detachment_cutoff_number'].'">';
                      $endloop = $row2['detachment_cutoff_number']; 

                      for ($i=$startloop; $i<=$endloop ; $i++) { 
                        $query = mysqli_query($connection, "SELECT * FROM detachment_cut_off
                          INNER JOIN calendar ON detachment_cut_off.cal_no = calendar.cal_no
                          WHERE detachment_cut_off.detachment_cutoff_number  = '$i'");
                        $check = mysqli_num_rows($query);
                        $show = mysqli_fetch_assoc($query);
                        echo '<tr>';

                          echo '<td>'; 
                            echo '<input class="form-control" type="hidden" name="'.$i.'detachment_cutoff_number" 
                            value="'.$show['detachment_cutoff_number'].'">';
                            echo $show['month'].' ';
                            echo $show['dateday'].' ';
                            echo $show['year'].' ';
                          echo '</td>';

                          echo '<td>'; 
                            echo $show['sched_day'].' ';
                          echo '</td>';

                          echo '<td>';
                            if ($show['type_of_day'] == 'normal_day') {
                              echo 'Normal Day'. ' ';
                            } elseif ($show['type_of_day'] == 'regular_holiday') {
                              echo 'Regular Holiday'. ' ';
                            } elseif ($show['type_of_day'] == 'special_holiday') {
                              echo 'Special Holiday'. ' ';
                            }
                          echo '</td>';

                          echo '<td>';
                            echo "<select class='form-control' name='".$i."day_or_night'>"; 
                              echo "<option value='night'>Night</option>";
                              echo "<option value='day'>Day</option>";
                            echo "</select>";
                          echo '</td>';

                          echo '<td>';
                            echo "<select class='form-control' name='".$i."ot_hours'>"; 
                              echo "<option value='0'>None</option>";
                              echo "<option value='1'>1 Hour</option>";
                              echo "<option value='2'>2 hours</option>";
                              echo "<option value='3'>3 Hours</option>";
                              echo "<option value='4'>4 hours</option>";
                            echo "</select>";
                          echo '</td>';

                          echo '<td>';
                            echo "<select class='form-control' name='".$i."attendance_type'>"; 
                              echo "<option value='present'>Present</option>";
                              echo "<option value='absent'>Absent</option>";
                              echo "<option value='day_off'>Day-off</option>";
                            echo "</select>";
                            echo '<input class="form-control" type="hidden" name="'.$i.'id_number" value="'.$display['id_number'].'">';
                          echo '</td>'; 

                        echo '</tr>';
                      }
                      $start = $startloop;
                      echo  "<input class='form-control' type='hidden' readonly name='start' value='".$start."'>";
                      $end = $i - 1;
                      echo  "<input class='form-control' type='hidden' readonly name='end' value='".$end."'>";
                      echo '<tr>';
                        echo '<td colspan="6">';
                          echo '<div class="row">'; 
                            echo '<div class="col text-center">';
                              echo '<button class="btn btn-success btn-lg" name="Q1submit" type="submit">' . 'Add Attendance' . '</button>';  
                            echo '</div>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                    } else { //if both rows cant find any data                  
                      echo '<td colspan="6">';
                        echo "Detachment Cut-off Date does not exist";
                      echo '</td>'; 
                    }
                    

                } else if($quarter == 'Q2') { //2nd Quarter of Cut-off
                  $testtargetmonth = $targetmonth + 1; //current month + 1
                  $targetclientcutoff = $display['client_number'];
                  if ($testtargetmonth == 2) { //convert month to int
                    $finaltest = 'February';
                  } elseif ($testtargetmonth == 3) {
                    $finaltest = 'March';
                  } elseif ($testtargetmonth == 4) {
                    $finaltest = 'April';
                  } elseif ($testtargetmonth == 5) {
                    $finaltest = 'May';
                  } elseif ($testtargetmonth == 6) {
                    $finaltest = 'June';
                  } elseif ($testtargetmonth == 7) {
                    $finaltest = 'July';
                  } elseif ($testtargetmonth == 8) {
                    $finaltest = 'August';
                  } elseif ($testtargetmonth == 9) {
                    $finaltest = 'September';
                  } elseif ($testtargetmonth == 10) {
                    $finaltest = 'October';
                  } elseif ($testtargetmonth == 11) {
                    $finaltest = 'November';
                  } elseif ($testtargetmonth == 12) {
                    $finaltest = 'December';
                  } elseif ($testtargetmonth > 12) {
                    $finaltest = 'January';
                  }

                  //echo $finaltest;
                  $test1 = $month.$finaltest.$quarter;
                  $targetquarter = $month.$quarter;

                  $query1 = mysqli_query($connection, "SELECT * FROM detachment_cut_off 
                      INNER JOIN calendar ON detachment_cut_off.cal_no = calendar.cal_no
                      WHERE 
                      detachment_cut_off.client_number = '$targetclientcutoff' AND
                      detachment_cut_off.quarter = '$test1' AND 
                      calendar.month = '$month' AND 
                      calendar.year = '$year'
                      ORDER BY detachment_cut_off.cal_no ASC LIMIT 1
                      ");
                    $query2 = mysqli_query($connection, "SELECT * FROM detachment_cut_off 
                      INNER JOIN calendar ON detachment_cut_off.cal_no = calendar.cal_no
                      WHERE 
                      detachment_cut_off.client_number = '$targetclientcutoff' AND
                      detachment_cut_off.quarter = '$test1' AND 
                      calendar.month = '$finaltest' AND 
                      calendar.year = '$year'
                      ORDER BY detachment_cut_off.cal_no DESC LIMIT 1
                      ");
                    $query3 = mysqli_query($connection, "SELECT * FROM detachment_cut_off 
                      INNER JOIN calendar ON detachment_cut_off.cal_no = calendar.cal_no
                      WHERE 
                      detachment_cut_off.client_number = '$targetclientcutoff' AND
                      detachment_cut_off.quarter = '$targetquarter' AND 
                      calendar.month = '$month' AND 
                      calendar.year = '$year'
                      ORDER BY detachment_cut_off.cal_no ASC LIMIT 1
                      ");
                    $query4 = mysqli_query($connection, "SELECT * FROM detachment_cut_off 
                      INNER JOIN calendar ON detachment_cut_off.cal_no = calendar.cal_no
                      WHERE 
                      detachment_cut_off.client_number = '$targetclientcutoff' AND
                      detachment_cut_off.quarter = '$targetquarter' AND 
                      calendar.month = '$month' AND 
                      calendar.year = '$year'
                      ORDER BY detachment_cut_off.cal_no DESC LIMIT 1
                      ");
                    $rows = mysqli_num_rows($query1);
                    $row = mysqli_fetch_assoc($query1);
                    $rows2 = mysqli_num_rows($query2);
                    $row2 = mysqli_fetch_assoc($query2);
                    $rows3 = mysqli_num_rows($query3);
                    $row3 = mysqli_fetch_assoc($query3);
                    $rows4 = mysqli_num_rows($query4);
                    $row4 = mysqli_fetch_assoc($query4);


                    if ($rows != 0 AND $rows2 != 0) {
                      echo '<input class="form-control" type="hidden" name="detachment_cut_off_number" value="'.$row['detachment_cutoff_number'].'">';
                      $startloop = $row['detachment_cutoff_number'];
                      echo '<input class="form-control" type="hidden" name="detachment_cut_off_number" value="'.$row2['detachment_cutoff_number'].'">';
                      $endloop = $row2['detachment_cutoff_number']; 

                      for ($i = $startloop; $i <= $endloop ; $i++) { 
                        $query = mysqli_query($connection, "SELECT * FROM detachment_cut_off
                          INNER JOIN calendar ON detachment_cut_off.cal_no = calendar.cal_no
                          WHERE detachment_cut_off.detachment_cutoff_number  = '$i'");
                        $check = mysqli_num_rows($query);
                        $show = mysqli_fetch_assoc($query);
                        echo '<tr>';

                          echo '<td>'; 
                            echo '<input class="form-control" type="hidden" name="'.$i.'detachment_cutoff_number" 
                            value="'.$show['detachment_cutoff_number'].'">';
                            echo $show['month'].' ';
                            echo $show['dateday'].' ';
                            echo $show['year'].' ';
                          echo '</td>';

                          echo '<td>'; 
                            echo $show['sched_day'].' ';
                          echo '</td>';

                          echo '<td>';
                            if ($show['type_of_day'] == 'normal_day') {
                              echo 'Normal Day'. ' ';
                            } elseif ($show['type_of_day'] == 'regular_holiday') {
                              echo 'Regular Holiday'. ' ';
                            } elseif ($show['type_of_day'] == 'special_holiday') {
                              echo 'Special Holiday'. ' ';
                            }
                          echo '</td>';

                          echo '<td>';
                            echo "<select class='form-control' name='".$i."day_or_night'>"; 
                              echo "<option value='night'>Night</option>";
                              echo "<option value='day'>Day</option>";
                            echo "</select>";
                          echo '</td>';

                          echo '<td>';
                            echo "<select class='form-control' name='".$i."ot_hours'>"; 
                              echo "<option value='0'>None</option>";
                              echo "<option value='1'>1 Hour</option>";
                              echo "<option value='2'>2 hours</option>";
                              echo "<option value='3'>3 Hours</option>";
                              echo "<option value='4'>4 hours</option>";
                            echo "</select>";
                          echo '</td>';

                          echo '<td>';
                            echo "<select class='form-control' name='".$i."attendance_type'>"; 
                              echo "<option value='present'>Present</option>";
                              echo "<option value='absent'>Absent</option>";
                              echo "<option value='day_off'>Day-off</option>";
                            echo "</select>";
                            echo '<input class="form-control" type="hidden" name="'.$i.'id_number" value="'.$display['id_number'].'">';
                          echo '</td>'; 

                        echo '</tr>';
                      }
                      $start1 = $startloop;
                      $end1 = $i - 1;
                      echo  "<input class='form-control' type='hidden' readonly name='start1' value='".$start1."'>";
                      echo  "<input class='form-control' type='hidden' readonly name='end1' value='".$end1."'>";
                      

                      echo '<tr>';
                        echo '<td colspan="6">';
                          echo '<div class="row">'; 
                            echo '<div class="col text-center">';
                              echo '<button class="btn btn-success btn-lg" name="Q2submit" type="submit">' . 'Add Attendance' . '</button>';  
                            echo '</div>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                    } elseif ($rows3 != 0 AND $rows4 != 0){
                        echo '<input class="form-control" type="hidden" name="detachment_cut_off_number" value="'.$row3['detachment_cutoff_number'].'">';
                        $startloop = $row3['detachment_cutoff_number'];
                        echo '<input class="form-control" type="hidden" name="detachment_cut_off_number" value="'.$row4['detachment_cutoff_number'].'">';
                        $endloop = $row4['detachment_cutoff_number']; 

                        for ($i = $startloop; $i <= $endloop ; $i++) { 
                          $query = mysqli_query($connection, "SELECT * FROM detachment_cut_off
                            INNER JOIN calendar ON detachment_cut_off.cal_no = calendar.cal_no
                            WHERE detachment_cut_off.detachment_cutoff_number  = '$i'");
                          $check = mysqli_num_rows($query);
                          $show = mysqli_fetch_assoc($query);
                          echo '<tr>';

                            echo '<td>'; 
                              echo '<input class="form-control" type="hidden" name="'.$i.'detachment_cutoff_number" 
                              value="'.$show['detachment_cutoff_number'].'">';
                              echo $show['month'].' ';
                              echo $show['dateday'].' ';
                              echo $show['year'].' ';
                            echo '</td>';

                            echo '<td>'; 
                              echo $show['sched_day'].' ';
                            echo '</td>';

                            echo '<td>';
                              if ($show['type_of_day'] == 'normal_day') {
                                echo 'Normal Day'. ' ';
                              } elseif ($show['type_of_day'] == 'regular_holiday') {
                                echo 'Regular Holiday'. ' ';
                              } elseif ($show['type_of_day'] == 'special_holiday') {
                                echo 'Special Holiday'. ' ';
                              }
                            echo '</td>';

                            echo '<td>';
                              echo "<select class='form-control' name='".$i."day_or_night'>"; 
                                echo "<option value='night'>Night</option>";
                                echo "<option value='day'>Day</option>";
                              echo "</select>";
                            echo '</td>';

                            echo '<td>';
                              echo "<select class='form-control' name='".$i."ot_hours'>"; 
                                echo "<option value='0'>None</option>";
                                echo "<option value='1'>1 Hour</option>";
                                echo "<option value='2'>2 hours</option>";
                                echo "<option value='3'>3 Hours</option>";
                                echo "<option value='4'>4 hours</option>";
                              echo "</select>";
                            echo '</td>';

                            echo '<td>';
                              echo "<select class='form-control' name='".$i."attendance_type'>"; 
                                echo "<option value='present'>Present</option>";
                                echo "<option value='absent'>Absent</option>";
                                echo "<option value='day_off'>Day-off</option>";
                              echo "</select>";
                              echo '<input class="form-control" type="hidden" name="'.$i.'id_number" value="'.$display['id_number'].'">';
                            echo '</td>'; 

                          echo '</tr>';
                        }
                        $start1 = $startloop;
                        $end1 = $i - 1;
                        echo  "<input class='form-control' type='hidden' readonly name='start1' value='".$start1."'>";
                        echo  "<input class='form-control' type='hidden' readonly name='end1' value='".$end1."'>";
                        

                        echo '<tr>';
                          echo '<td colspan="6">';
                            echo '<div class="row">'; 
                              echo '<div class="col text-center">';
                                echo '<button class="btn btn-success btn-lg" name="Q2submit" type="submit">' . 'Add Attendance' . '</button>';  
                              echo '</div>';
                            echo '</div>';
                          echo '</td>';
                        echo '</tr>';

                    } else { //if both rows cant find any data                  
                      echo '<td colspan="6">';
                        echo "Detachment Cut-off Date does not exist";
                      echo '</td>'; 
                    }   
                }
              } else {
                echo '<table class="table table-hover">';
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
                echo '<td colspan="6">';
                  echo "Unable to fetch";
                echo '</td>'; 
              }
            }
          } 

        ?> 
          </tbody>
        </table>
        </form>
      </form>       
    </div>
  </main>
    

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>