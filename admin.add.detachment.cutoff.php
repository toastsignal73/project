<?php
include ('dbconnection.php');
include ('session.admin.php');
$currentyear = date("Y"); 
$getname = mysqli_query($connection, "SELECT * FROM admin_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

  if (isset($_POST['Q1'])) {
      $count1 = mysqli_real_escape_string($connection, $_POST['start']);
      $count = mysqli_real_escape_string($connection, $_POST['end']);
      for ($i = $count1; $i <= $count ; $i++) { 
        if (empty($_POST[''.$i.'client_number']) 
          OR empty($_POST[''.$i.'cal_no']) 
          OR empty($_POST[''.$i.'quarter'])) {
          echo '<script>alert("Answer all the required fields!")</script>';
        } else {
          $client_number = mysqli_real_escape_string($connection, $_POST[$i.'client_number']);
          $cal_no = mysqli_real_escape_string($connection, $_POST[$i.'cal_no']);
          $quarter = mysqli_real_escape_string($connection, $_POST[$i.'quarter']);

          $query = mysqli_query($connection, "SELECT * FROM detachment_cut_off WHERE client_number = '$client_number' AND cal_no = '$cal_no' AND quarter = '$quarter'");
          $rows = mysqli_num_rows($query);
        }
      }
          if ($rows == 1 ) {
            echo '<script>alert("This Date is already exist.")</script>';
          } else {
            $count1s = mysqli_real_escape_string($connection, $_POST['start']);
            $counts = mysqli_real_escape_string($connection, $_POST['end']);
            for ($i = $count1s; $i <= $counts ; $i++) { 
              $client_number1 = mysqli_real_escape_string($connection, $_POST[$i.'client_number']);
              $cal_no1 = mysqli_real_escape_string($connection, $_POST[$i.'cal_no']);
              $quarter1 = mysqli_real_escape_string($connection, $_POST[$i.'quarter']);

              $insert_cutoff = "INSERT INTO detachment_cut_off (client_number, cal_no, quarter) VALUES ('$client_number1', '$cal_no1', '$quarter1')";

              mysqli_query($connection, $insert_cutoff);
            }
          echo '<script>alert("Successfuly inserted the Cut-off Date.")</script>';
          mysqli_close($connection);
          }

    } else if (isset($_POST['Q2'])) {
      $count1 = mysqli_real_escape_string($connection, $_POST['start']);
      $count = mysqli_real_escape_string($connection, $_POST['end']);
      for ($i = $count1; $i <= $count ; $i++) { 
        if (empty($_POST[''.$i.'client_number']) 
          OR empty($_POST[''.$i.'cal_no']) 
          OR empty($_POST[''.$i.'quarter'])) {
          echo '<script>alert("Answer all the required fields!")</script>';
        } else {
          $client_number = mysqli_real_escape_string($connection, $_POST[$i.'client_number']);
          $cal_no = mysqli_real_escape_string($connection, $_POST[$i.'cal_no']);
          $quarter = mysqli_real_escape_string($connection, $_POST[$i.'quarter']);

          $query = mysqli_query($connection, "SELECT * FROM detachment_cut_off WHERE client_number = '$client_number' AND cal_no = '$cal_no' AND quarter = '$quarter'");
          $rows = mysqli_num_rows($query);
        }
      }      
          if ($rows == 1 ) {
            echo '<script>alert("This Date is already exist.")</script>';
          } else {
            $count1s = mysqli_real_escape_string($connection, $_POST['start']);
            $counts = mysqli_real_escape_string($connection, $_POST['end']);
            for ($i = $count1s; $i <= $counts ; $i++) { 
              $client_number1 = mysqli_real_escape_string($connection, $_POST[$i.'client_number']);
              $cal_no1 = mysqli_real_escape_string($connection, $_POST[$i.'cal_no']);
              $quarter1 = mysqli_real_escape_string($connection, $_POST[$i.'quarter']);

              $insert_cutoff = "INSERT INTO detachment_cut_off (client_number, cal_no, quarter) VALUES ('$client_number1', '$cal_no1', '$quarter1')";

              mysqli_query($connection, $insert_cutoff);
            }
          echo '<script>alert("Successfuly inserted the Attendace to the employee.")</script>';
          mysqli_close($connection);
          }

    } else if (isset($_POST['Q3'])) {
      $count1 = mysqli_real_escape_string($connection, $_POST['start']);
      $count = mysqli_real_escape_string($connection, $_POST['end1']);
      for ($i = $count1; $i <= $count ; $i++) { 
        if (empty($_POST[''.$i.'client_number']) 
          OR empty($_POST[''.$i.'cal_no']) 
          OR empty($_POST[''.$i.'quarter'])) {
          echo '<script>alert("Answer all the required fields!")</script>';
        } else {
          $client_number = mysqli_real_escape_string($connection, $_POST[$i.'client_number']);
          $cal_no = mysqli_real_escape_string($connection, $_POST[$i.'cal_no']);
          $quarter = mysqli_real_escape_string($connection, $_POST[$i.'quarter']);

          $query = mysqli_query($connection, "SELECT * FROM detachment_cut_off WHERE client_number = '$client_number' AND cal_no = '$cal_no' AND quarter = '$quarter'");
          $rows = mysqli_num_rows($query);
        }
      }
      $countz = mysqli_real_escape_string($connection, $_POST['end2']);
      for ($d = 1; $d <= $countz ; $d++) { 
        if (empty($_POST[''.$d.'client_number']) 
          OR empty($_POST[''.$d.'cal_no']) 
          OR empty($_POST[''.$d.'quarter'])) {
          echo '<script>alert("Answer all the required fields!")</script>';
        } else {
          $client_number = mysqli_real_escape_string($connection, $_POST[$d.'client_number']);
          $cal_no = mysqli_real_escape_string($connection, $_POST[$d.'cal_no']);
          $quarter = mysqli_real_escape_string($connection, $_POST[$d.'quarter']);

          $query = mysqli_query($connection, "SELECT * FROM detachment_cut_off WHERE client_number = '$client_number' AND cal_no = '$cal_no' AND quarter = '$quarter'");
          $rows = mysqli_num_rows($query);
        }
      }
          if ($rows == 1 ) {
            echo '<script>alert("This Date is already exist.")</script>';
          } else {
            $count1s = mysqli_real_escape_string($connection, $_POST['start']);
            $counts = mysqli_real_escape_string($connection, $_POST['end1']);
            for ($i = $count1s; $i <= $counts ; $i++) { 
              $client_number1 = mysqli_real_escape_string($connection, $_POST[$i.'client_number']);
              $cal_no1 = mysqli_real_escape_string($connection, $_POST[$i.'cal_no']);
              $quarter1 = mysqli_real_escape_string($connection, $_POST[$i.'quarter']);

              $insert_cutoff = "INSERT INTO detachment_cut_off (client_number, cal_no, quarter) VALUES ('$client_number1', '$cal_no1', '$quarter1')";

              mysqli_query($connection, $insert_cutoff);
            }
            $countzs = mysqli_real_escape_string($connection, $_POST['end2']);
            for ($d = 1; $d <= $countzs ; $d++) { 
              $client_number1 = mysqli_real_escape_string($connection, $_POST[$d.'client_number']);
              $cal_no1 = mysqli_real_escape_string($connection, $_POST[$d.'cal_no']);
              $quarter1 = mysqli_real_escape_string($connection, $_POST[$d.'quarter']);

              $insert_cutoff = "INSERT INTO detachment_cut_off (client_number, cal_no, quarter) VALUES ('$client_number1', '$cal_no1', '$quarter1')";

              mysqli_query($connection, $insert_cutoff);
            }
          echo '<script>alert("Successfuly inserted the Attendace to the employee.")</script>';
          mysqli_close($connection);
          }

    } 

      /*if (mysqli_query($connection, $insert)) {
        //recent activity
          $time = date_default_timezone_set("Asia/Manila");
          $timetoday = date("h:i:sa");
          $datetoday = date("m/d/Y");

          $queryrecent = "INSERT INTO recent_activity_info (id_number, act_date, act_time, act_info) 
          VALUES ('$login_session', '$datetoday', '$timetoday', 'Added employee attendance')";

          mysqli_query($connection, $queryrecent);
          
        echo '<script>alert("Successfully added into the database")</script>';
        echo("<script>window.location = 'staff.list.attendance.php';</script>");
      } else {
        echo '<script>alert("Error adding into the database")</script>';
        echo("<script>window.location = 'staff.add.attendance.php';</script>");
      }
      mysqli_close($connection);
  }*/

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detachment Cut-off</title>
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
          Detachment Cut-off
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
    <h2>Add Detachment Cut-off</h2>

    <form method="POST">
      <div class="input-group">
        <div class="form-group w-25">
          <p>
            <select class="form-control" name="client_number" onchange="FetchQuarter(this.value)">
              <option value="<?php NULL ?>">Select Detachment</option>
              <?php
                $querypos = "SELECT * FROM client_info ORDER BY client_name ASC";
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
        <div class="form-group w-25">
          <p>
            <select class="form-control" name="quarter">
              <option value="<?php NULL ?>">Select Quarter</option>
              <option value="Q1">1st Quarter</option>
              <option value="Q2">2nd Quarter</option>
            </select>
          </p>
        </div>
        <div class="form-group w-25">
          <p>From:
            <select class="form-control" name="monthtarget1">
              <option value="<?php NULL ?>">Select Month</option>
              <?php
                $querypos = "SELECT month, count(*) AS c FROM calendar GROUP BY month HAVING c > 1 ORDER BY cal_no ASC";
                $resultpos = mysqli_query($connection, $querypos);
                if (mysqli_num_rows($resultpos) > 0) {
                  while ($row = mysqli_fetch_assoc($resultpos)) {
                    echo '<option value='.$row['month'].'>'.$row['month'].'</option>';
                  }
                }
              ?>
            </select>
          </p>  
          <p>
            <select class="form-control" name="yeartarget1">
              <option value="<?php NULL ?>">Select Year</option>
                <?php
                  $querypos = "SELECT year, count(*) AS c FROM calendar GROUP BY year HAVING c > 1 ORDER BY year ASC";
                  $resultpos = mysqli_query($connection, $querypos);
                  if (mysqli_num_rows($resultpos) > 0) {
                    while ($row = mysqli_fetch_assoc($resultpos)) {
                            echo '<option value='.$row['year'].'>'.$row['year'].'</option>';
                    }
                  }
                ?>
            </select>
          </p>   
          <p>
            <input type="number" class="form-control" name="daytarget1" placeholder="Day..." min="1" max="31">
          </p>
        </div> 
        <div class="form-group w-25">
          <p>To:
            <select class="form-control" name="monthtarget2">
              <option value="<?php NULL ?>">Select Month</option>
              <?php
                $querypos = "SELECT month, count(*) AS c FROM calendar GROUP BY month HAVING c > 1 ORDER BY cal_no ASC";
                $resultpos = mysqli_query($connection, $querypos);
                if (mysqli_num_rows($resultpos) > 0) {
                  while ($row = mysqli_fetch_assoc($resultpos)) {
                    echo '<option value='.$row['month'].'>'.$row['month'].'</option>';
                  }
                }
              ?>
            </select>
          </p>
          <p>
            <select class="form-control" name="yeartarget2">
              <option value="<?php NULL ?>">Select Year</option>
                <?php
                  $querypos = "SELECT year, count(*) AS c FROM calendar GROUP BY year HAVING c > 1 ORDER BY year ASC";
                  $resultpos = mysqli_query($connection, $querypos);
                  if (mysqli_num_rows($resultpos) > 0) {
                    while ($row = mysqli_fetch_assoc($resultpos)) {
                      echo '<option value='.$row['year'].'>'.$row['year'].'</option>';
                    }
                  }
                ?>
            </select>
          </p>   
          <p>
            <input type="number" class="form-control" name="daytarget2" placeholder="Day..." min="1" max="31">
          </p>
        </div>
        <div class="form-group mx-2 w-25">          
          <p>
            <button class="btn btn-success btn-md" name="targets" type="submit">Generate Calendar</button>
          </p>
        </div>
      </div> 
    </form> 

    <form method="POST">
      <?php
    if (isset($_POST['targets'])) {
      if (empty($_POST['client_number']) OR 
        empty($_POST['quarter'])  OR 
        empty($_POST['monthtarget1'])  OR 
        empty($_POST['monthtarget2']) OR
        empty($_POST['daytarget1']) OR
        empty($_POST['daytarget2']) OR
        empty($_POST['yeartarget1']) OR
        empty($_POST['yeartarget2'])  ) {
        echo '<script>alert("Answer all the required fields!")</script>';
      } else {
        echo '<table class="table table-bordered">';
                echo "<thead>";
                  echo "<tr>";
                    echo "<th>"."Date"."</th>";
                    echo "<th>"."Day"."</th>";
                    echo "<th>"."Type"."</th>";
                    echo "<th>"."Quarter"."</th>";
                  echo "</tr>";
                echo "</thead>";
                echo "<tbody>";

                $client_number = $_POST['client_number'];
        $quarter = $_POST['quarter'];
        $monthtarget1 = $_POST['monthtarget1'];
        $monthtarget2 = $_POST['monthtarget2'];
        $daytarget1 = $_POST['daytarget1'];
        $daytarget2 = $_POST['daytarget2'];
        $yeartarget1 = $_POST['yeartarget1'];
        $yeartarget2 = $_POST['yeartarget2'];

        //FOR SECOND QUARTER ONLY
                if ($monthtarget1 == 'January') {
                  $targetmonth = 1;
                } elseif ($monthtarget1 == 'February') {
                  $targetmonth = 2;
                } elseif ($monthtarget1 == 'March') {
                  $targetmonth = 3;
                } elseif ($monthtarget1 == 'April') {
                  $targetmonth = 4;
                } elseif ($monthtarget1 == 'May') {
                  $targetmonth = 5;
                } elseif ($monthtarget1 == 'June') {
                  $targetmonth = 6;
                } elseif ($monthtarget1 == 'July') {
                  $targetmonth = 7;
                } elseif ($monthtarget1 == 'August') {
                  $targetmonth = 8;
                } elseif ($monthtarget1 == 'September') {
                  $targetmonth = 9;
                } elseif ($monthtarget1 == 'Octorber') {
                  $targetmonth = 10;
                } elseif ($monthtarget1 == 'November') {
                  $targetmonth = 11;
                } elseif ($monthtarget1 == 'December') {
                  $targetmonth = 12;
                }


                $number = cal_days_in_month(CAL_GREGORIAN, $targetmonth, $yeartarget1);


        if ($quarter == 'Q1') {
          $queryclientinfo = mysqli_query($connection, "SELECT * FROM client_info WHERE client_number = '$client_number'");
          $fetchclient = mysqli_fetch_array($queryclientinfo);
          echo 'Client: '.$fetchclient['client_name'].'<br>';
          echo 'Quarter: '.$quarter.'st'.'<br>';
          for ($i = $daytarget1; $i <= $daytarget2; $i++) { 
            $querycalendar = mysqli_query($connection, "SELECT * FROM calendar WHERE month = '$monthtarget1' AND dateday = '$i' AND year = '$yeartarget1' ORDER BY dateday ASC");
            $show = mysqli_fetch_assoc($querycalendar);

            echo '<tr>';

                        echo "<td>";
                          echo '<input class="form-control" type="hidden" name="'.$i.'client_number" value="'.$client_number.'">';
                          echo '<input class="form-control" type="hidden" name="'.$i.'cal_no" value="'.$show['cal_no'].'">';
                          echo $show['month'] . ' ';
                          echo $show['dateday'] . ' ';
                          echo $show['year']. ' ';
                        echo "</td>";

                        echo "<td>";
                          echo $show['sched_day']. ' ';
                        echo "</td>";

                        echo '<td>';
                          if ($show['type_of_day'] == 'normal_day') {
                            echo 'Normal Day'. ' ';
                          } elseif ($show['type_of_day'] == 'regular_holiday') {
                            echo 'Regular Holiday'. ' ';
                          } elseif ($show['type_of_day'] == 'special_holiday') {
                            echo 'Special Holiday'. ' ';
                          }
                        echo '</td>';

                        echo "<td>";
                        echo '<input class="form-control" type="hidden" name="'.$i.'quarter" value="'.$monthtarget1.$quarter.'">';
                          echo $monthtarget1.$quarter;
                        echo "</td>";


            echo '<tr>';
          }
          $start = $_POST['daytarget1'];
          echo  "<input class='form-control' type='hidden' readonly name='start' value='".$start."'>";
          $end = $i - 1;
          echo  "<input class='form-control' type='hidden' readonly name='end' value='".$end."'>";
                echo "</tbody>";  
                echo "</table>"; 

                echo '<div class="row">'; 
                echo '<div class="col text-center">';
                  echo '<button class="btn btn-success btn-lg" name="Q1" type="submit">' . 'Add Cut-off Date' . '</button>';  
                echo '</div>';
                echo '</div>';  
        } elseif ($quarter == 'Q2' AND $monthtarget1 == $monthtarget2) {
          $queryclientinfo = mysqli_query($connection, "SELECT * FROM client_info WHERE client_number = '$client_number'");
          $fetchclient = mysqli_fetch_array($queryclientinfo);
          echo 'Client: '.$fetchclient['client_name'].'<br>';
          echo 'Quarter: '.$quarter.'nd'.'<br>';
          for ($i= $daytarget1; $i <= $daytarget2; $i++) { 
            $querycalendar = mysqli_query($connection, "SELECT * FROM calendar WHERE month = '$monthtarget1' AND dateday = '$i' AND year = '$yeartarget1' ORDER BY dateday ASC");
            $show = mysqli_fetch_assoc($querycalendar);
            echo '<tr>';

                        echo "<td>";
                          echo '<input class="form-control" type="hidden" name="'.$i.'client_number" value="'.$client_number.'">';
                          echo '<input class="form-control" type="hidden" name="'.$i.'cal_no" value="'.$show['cal_no'].'">';
                          echo $show['month'] . ' ';
                          echo $show['dateday'] . ' ';
                          echo $show['year']. ' ';
                        echo "</td>";

                        echo "<td>";
                          echo $show['sched_day']. ' ';
                        echo "</td>";

                        echo '<td>';
                          if ($show['type_of_day'] == 'normal_day') {
                            echo 'Normal Day'. ' ';
                          } elseif ($show['type_of_day'] == 'regular_holiday') {
                            echo 'Regular Holiday'. ' ';
                          } elseif ($show['type_of_day'] == 'special_holiday') {
                            echo 'Special Holiday'. ' ';
                          }
                        echo '</td>';

                        echo "<td>";
                        echo '<input class="form-control" type="hidden" name="'.$i.'quarter" value="'.$monthtarget1.$quarter.'">';
                          echo $monthtarget1.$quarter;
                        echo "</td>";


            echo '<tr>';
          }
          $start = $_POST['daytarget1'];
          echo  "<input class='form-control' type='hidden' readonly name='start' value='".$start."'>";
          $end = $i - 1;
          echo  "<input class='form-control' type='hidden' readonly name='end' value='".$end."'>";
                echo "</tbody>";  
                echo "</table>"; 

                echo '<div class="row">'; 
                echo '<div class="col text-center">';
                  echo '<button class="btn btn-success btn-lg" name="Q2" type="submit">' . 'Add Cut-off Date' . '</button>';  
                echo '</div>';
                echo '</div>';
        } elseif ($quarter == 'Q2') {
            //1st month
            for ($i= $daytarget1; $i <= $number; $i++) { 
              $querycalendar = mysqli_query($connection, "SELECT * FROM calendar WHERE month = '$monthtarget1' AND dateday = '$i' AND year = '$yeartarget1' ORDER BY dateday ASC");
              $show = mysqli_fetch_assoc($querycalendar);
              echo '<tr>';

                        echo "<td>";
                          echo '<input class="form-control" type="hidden" name="'.$i.'client_number" value="'.$client_number.'">';
                          echo '<input class="form-control" type="hidden" name="'.$i.'cal_no" value="'.$show['cal_no'].'">';
                          echo $show['month'] . ' ';
                          echo $show['dateday'] . ' ';
                          echo $show['year']. ' ';
                        echo "</td>";

                        echo "<td>";
                          echo $show['sched_day']. ' ';
                        echo "</td>";

                        echo '<td>';
                          if ($show['type_of_day'] == 'normal_day') {
                            echo 'Normal Day'. ' ';
                          } elseif ($show['type_of_day'] == 'regular_holiday') {
                            echo 'Regular Holiday'. ' ';
                          } elseif ($show['type_of_day'] == 'special_holiday') {
                            echo 'Special Holiday'. ' ';
                          }
                        echo '</td>';

                        echo "<td>";
                        echo '<input class="form-control" type="hidden" name="'.$i.'quarter" value="'.$monthtarget1.$monthtarget2.$quarter.'">';
                          echo $monthtarget1.$monthtarget2.$quarter;
                        echo "</td>";


            echo '<tr>';
            } 
            $start = $_POST['daytarget1'];
            echo  "<input class='form-control' type='hidden' readonly name='start' value='".$start."'>";
            $end1 = $i - 1;
            echo  "<input class='form-control' type='hidden' readonly name='end1' value='".$end1."'>";
            //2nd month
            for ($d=1; $d <= $daytarget2 ; $d++) { 
              $querycalendar = mysqli_query($connection, "SELECT * FROM calendar WHERE month = '$monthtarget2' AND dateday = '$d' AND year = '$yeartarget1' ORDER BY dateday ASC");
              $show = mysqli_fetch_assoc($querycalendar);
                echo '<tr>';

                        echo "<td>";
                          echo '<input class="form-control" type="hidden" name="'.$d.'client_number" value="'.$client_number.'">';
                          echo '<input class="form-control" type="hidden" name="'.$d.'cal_no" value="'.$show['cal_no'].'">';
                          echo $show['month'] . ' ';
                          echo $show['dateday'] . ' ';
                          echo $show['year']. ' ';
                        echo "</td>";

                        echo "<td>";
                          echo $show['sched_day']. ' ';
                        echo "</td>";


                        echo '<td>';
                          if ($show['type_of_day'] == 'normal_day') {
                            echo 'Normal Day'. ' ';
                          } elseif ($show['type_of_day'] == 'regular_holiday') {
                            echo 'Regular Holiday'. ' ';
                          } elseif ($show['type_of_day'] == 'special_holiday') {
                            echo 'Special Holiday'. ' ';
                          }
                        echo '</td>';

                        echo "<td>";
                        echo '<input class="form-control" type="hidden" name="'.$d.'quarter" value="'.$monthtarget1.$monthtarget2.$quarter.'">';
                          echo $monthtarget1.$monthtarget2.$quarter;
                        echo "</td>";
                        
                echo '<tr>';
            } 
            $end2 = $d - 1;
            echo  "<input class='form-control' type='hidden' readonly name='end2' value='".$end2."'>";
                echo "</tbody>";  
                echo "</table>"; 

                echo '<div class="row">'; 
                echo '<div class="col text-center">';
                  echo '<button class="btn btn-success btn-lg" name="Q3" type="submit">' . 'Add Cut-off' . '</button>';  
                echo '</div>';
                echo '</div>';
        }
      }
    }
  ?>
    </form>
  </div>
</main>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>