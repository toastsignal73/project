<?php
include ('dbconnection.php');
include ('session.hr.php'); 
$getname = mysqli_query($connection, "SELECT * FROM emp_hr_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <title>Detachment</title>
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
          Detachment List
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
     
       <div class="search-wrapper">
           <span class="las la-search"></span>
              <input type="text" class="input-box" placeholder="Search ID Number here."/>
          </div>
  
         <div class="recent-grid">
          <div class="projects">
            <div class="card">
              <div class="card-header">
                
          <div class="card-body">  
          <button2><a href="hr.add.detachment.php">Assign Detachment <span class="la la-plus"></span></a></button2>     
        <table id="myTable" class="table table-hover table-bordered">
          <thead>
            <tr>
            <?php 
            $ses_sql = mysqli_query($connection, "SELECT * FROM employee_detachment_info 
              INNER JOIN employee_info ON employee_detachment_info.id_number = employee_info.id_number
              INNER JOIN client_info ON employee_detachment_info.client_number = client_info.client_number");
            $rows = mysqli_num_rows($ses_sql);
                echo "<td>ID</td>";
                echo "<td>Employee Name</td>";
                echo "<td>Detachment</td>";
                echo "<td>Start Date</td>";
                echo "<td>End Date</td>";
                echo "<td>Action</td>";
            ?>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($row!=0) {
               while ($row = mysqli_fetch_assoc($ses_sql)) {
                echo "<tr>";
                  echo "<td>" . $row['id_number'] . "</td>";
                  echo "<td>" . $row['lastname'] . ", " . $row['firstname'] ."</td>";
                  echo "<td>" . $row['client_name'] . "</td>";
                  echo "<td>" . $row['date_start'] . "</td>";
                  echo "<td>" . $row['date_end'] . "</td>";
                  echo "<td>" . $row['status'] . "</td>";
                  echo '<td>'; 
                    echo '<button><a class="btn btn-success btn-sm mr-3 w-25" href="#.php?id='. $row['employee_detachment_number'] .'" role="button">Edit</button></a>';
                    if ($row['status'] == 'active') {
                      echo '<button1><a class="btn btn-danger btn-sm mr-3 w-25" href="#.php?id='. $row['employee_detachment_number'] .'" role="button">Make Inactive</button1></a>';
                    } elseif ($row['status'] == 'inactive') {
                      echo '<a class="btn btn-warning btn-sm mr-3 w-25" href="#.php?id='. $row['employee_detachment_number'] .'" role="button">Make Active</a>';
                    }
                  echo '</td>';
                echo "</tr>";
               }
             } 
            mysqli_close($connection);
            ?>               
          </tbody>
        </table> 
        </div>
    </div>  
  </div>
</div>
</div>
      </main>   
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>    
</body>
</html>

