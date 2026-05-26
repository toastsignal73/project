<?php
include ('dbconnection.php');
include ('session.staff.php'); 
$getname = mysqli_query($connection, "SELECT * FROM emp_staff_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <title>Attendance List</title>
    <link rel="stylesheet" type="text/css" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="css/admin.emp.css?v=<?php echo time();?>">
   
    <link rel="stylesheet"href="https://fonts.googleapis.com/css?family=Helvetica">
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
        
  
        <div class="recent-grid">
          <div class="projects">
            <div class="card">
              <div class="card-header">    
                <div class="card-body">  
                   
                   
                  <form method="POST">
                    <div class="form-group mx-2 w-25">          
                        <p>
                          
                          <input class="form-control" type="date" name="date_end"> 
                          <button class="btn btn-success btn-md" name="targets" type="submit">Search Date</button>
                          <button style="margin-left: 300px;"><a href="staff.add.attendance.php">Add Attendance<span class="la la-plus"></span></a></button>
                          <br>
                          <br>
                        </p>
                      </div> 
                        
                  </form>

                  <form method="POST">
                    <select class="form-control" name="company">
                    <option value="">Select Detachment...</option>
                    
                  </select>

                    <?php   
                      if (isset($_POST['targets'])) {
                        if (empty($_POST['date_end'])) {
                          echo("<script>alert('Please Select a Date!')</script>");
                          echo("<script>window.location = 'staff.list.attendance.php';</script>");
                          } else { 
                            $datetarget = $_POST['date_end'];
                            $ses_sql = mysqli_query($connection, "SELECT * FROM employee_attendance_info 
                              INNER JOIN employee_info ON employee_attendance_info.id_number = employee_info.id_number 
                              WHERE employee_info.status = 'active' AND 
                                    employee_attendance_info.date_end = '$datetarget' 
                                    ORDER BY date_end DESC");
                            $rows = mysqli_num_rows($ses_sql);
                            
                              if ($rows == 1) {
                                echo '<form method="POST">';
                                  echo '<input type="text" class="form-control" id="myInput" onkeyup="myFunction()" placeholder="Search Name..">';
                                echo '</form>';
                                echo '<table id="myTable" class="table table-hover table-bordered">';
                                echo '<thead>';
                                  echo '<tr>';      
                                    echo "<td>ID</td>";
                                    echo "<td>Employee name</td>";
                                    echo "<td>Detachment</td>";
                                    echo "<td>Days Present</td>";
 
                                    echo "<td>Day/Night</td>";
                                    echo "<td>Over Time (Total Hours)</td>";
                                    echo "<td>Regular Holiday (Days)</td>";
                                    echo "<td>Special Holiday (Days)</td>";
                                    echo "<td>Date</td>";
                                    echo "<td>Action</td>";
                                  echo '</tr>';
                                echo '</thead>';
                                echo '<tbody>';
                                  if ($rows != 0) {
                                    while ($row = mysqli_fetch_assoc($ses_sql)) {
                                      echo "<tr>";
                                        echo "<td>" . $row['id_number'] . "</td>";
                                        echo "<td>" . $row['lastname'] . ", " . $row['firstname'] . "</td>";
                                        echo "<td>" . $row['days_present'] . "</td>";
                                        echo "<td>" . $row['days_absent'] . "</td>";
                                        echo "<td>" . $row['day_or_night'] . "</td>";
                                        echo "<td>" . $row['over_time_hours'] . "</td>";
                                        echo "<td>" . $row['regular_holidays'] . "</td>";
                                        echo "<td>" . $row['special_holidays'] . "</td>";
                                        echo "<td>" . $row['date_end'] . "</td>";
                                        echo '<td>'; 
                                          echo '<button><a class="btn btn-success btn-sm mr-3 w-25" href="staff.edit.attendance.php?id='. $row['attendance_number'] .'" role="button">Edit</button></a>';
                                        echo '</td>';
                                      echo "</tr>";
                                    }
                                  }
                                  mysqli_close($connection);
                                echo '</tbody>';
                               echo '</table>'; 
                              } else {
                                echo '<form method="POST">';
                                  echo '<input type="text" class="form-control" id="myInput" onkeyup="myFunction()" placeholder="Search Name..">';
                                echo '</form>';
                                echo '<table id="myTable" class="table table-hover table-bordered">';
                                echo '<thead>';
                                  echo '<tr>';      
                                    echo "<td>ID</td>";
                                    echo "<td>Employee name</td>";
                                    echo "<td>Detachment</td>";
                                    echo "<td>Days Present</td>";
                            
                                    echo "<td>Day/Night</td>";
                                    echo "<td>Over Time </td>";
                                    echo "<td>Regular Holiday </td>";
                                    echo "<td>Special Holiday </td>";
                                    echo "<td>Date</td>";
                                    echo "<td>Action</td>";
                                  echo '</tr>';
                                echo '</thead>';
                                echo '<tbody>';
                                  echo '<tr>';
                                    echo '<td colspan="7">' . 'no data'. '</td>';
                                  echo '</tr>';
                                echo '</tbody>';
                               echo '</table>';
                              }
                          }             
                      } else {
                        echo '<form method="POST">';
                          echo '<input type="text" class="form-control" id="myInput" onkeyup="myFunction()" placeholder="Search Name..">';
                        echo '</form>';
                        echo '<table id="myTable" class="table table-hover table-bordered">';
                                echo '<thead>';
                                  echo '<tr>';
                                  $ses_sql = mysqli_query($connection, "SELECT * FROM employee_attendance_info INNER JOIN employee_info ON employee_attendance_info.id_number = employee_info.id_number WHERE employee_info.status = 'active'  ORDER BY date_end DESC");
                                  $rows = mysqli_num_rows($ses_sql);
                                    echo "<td>ID</td>";
                                    echo "<td>Employee name</td>";
                                    echo "<td>Detachment</td>";
                                    echo "<td>Days Present</td>";

                                    echo "<td>Day/Night</td>";
                                    echo "<td>Over Time (Total Hours)</td>";
                                    echo "<td>Regular Holiday (Days)</td>";
                                    echo "<td>Special Holiday (Days)</td>";
                                    echo "<td>Date</td>";
                                    echo "<td>Action</td>";
                                  echo '</tr>';
                                echo '</thead>';
                                echo '<tbody>';
                                  if ($rows != 0) {
                                    while ($row = mysqli_fetch_assoc($ses_sql)) {
                                      echo "<tr>";
                                        echo "<td>" . $row['id_number'] . "</td>";
                                        echo "<td>" . $row['lastname'] . ", " . $row['firstname'] . "</td>";
                                        echo "<td>" . $row['days_present'] . "</td>";
                                        echo "<td>" . $row['days_absent'] . "</td>";
                                        echo "<td>" . $row['day_or_night'] . "</td>";
                                        echo "<td>" . $row['over_time_hours'] . "</td>";
                                        echo "<td>" . $row['regular_holidays'] . "</td>";
                                        echo "<td>" . $row['special_holidays'] . "</td>";
                                        echo "<td>" . $row['date_end'] . "</td>";
                                        echo '<td>'; 
                                          echo '<button><a class="btn btn-success btn-sm mr-3 w-25" href="staff.edit.attendance.php?id='. $row['attendance_number'] .'" role="button">Edit</button></a>';
                                        echo '</td>';
                                      echo "</tr>";
                                    }
                                  }
                                  mysqli_close($connection);
                                echo '</tbody>';
                               echo '</table>'; 
                      }
                          ?>
                  </form> 
                </div>
              </div> 
            </div>
          </div>
        </div>
      </main>   
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>  
  <script>
  function myFunction() {
    // Declare variables
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("myInput");
    filter = input.value.toUpperCase();
    table = document.getElementById("myTable");
    tr = table.getElementsByTagName("tr");

    // Loop through all table rows, and hide those who don't match the search query
    for (i = 0; i < tr.length; i++) {
      td = tr[i].getElementsByTagName("td")[1];
      if (td) {
        txtValue = td.textContent || td.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      }
    }
  }
  </script>  
</body>
</html>

