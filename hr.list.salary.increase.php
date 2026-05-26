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
    <title>Position</title>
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
          Salary Increase List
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
              
        <table id="myTable" class="table table-hover table-bordered">
          <thead>
            <tr>
            <?php 
            $ses_sql = mysqli_query($connection, "SELECT * FROM employee_info 
              INNER JOIN employee_salary_info ON employee_info.id_number = employee_salary_info.id_number
              INNER JOIN position_info ON employee_info.pos_id = position_info.pos_id


              ");
            $rows = mysqli_num_rows($ses_sql);
                echo "<td>ID</td>";
                echo "<td>Name</td>";
                echo "<td>Rate Per Day</td>";
                echo "<td>Amount Increase Per Day</td>";
                echo "<td>Others</td>";
                echo "<td>Total</td>";
                echo "<td>Action</td>";
            ?>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($rows!=0) {
               while ($row = mysqli_fetch_assoc($ses_sql)) {
                echo "<tr>";
                  echo "<td>" . $row['id_number'] . "</td>";
                  echo "<td>" . $row['lastname'] . ', ' . $row['firstname'] . "</td>";
                  echo "<td>" . $row['rate_per_hour'] . "</td>";
                  echo "<td>" . $row['amount_increase_per_day'] . "</td>";
                  echo "<td>" . $row['others'] . "</td>";
                  //Calculation of TOTAL SALARY of an employee
                  $get_rate_per_day = $row['rate_per_hour'];
                  $get_amount_increase_per_day = $row['amount_increase_per_day'];
                  $get_others = $row['others'];
                  $total_salary = $get_rate_per_day + $get_amount_increase_per_day + $get_others; 
                  echo "<td>" . $total_salary . "</td>";
                  echo '<td>'; 
                    echo '<button><a class="btn btn-success btn-sm mr-3 w-25" href="#.php?id='.$row['id_number'].'" role="button">Edit</button></a>';
                  echo '</td>';
                echo "</tr>";
               }
             } else {
               echo "<tr>";
                 echo '<td colspan="4">' . 'No Data' . '</td>';
                echo "</tr>";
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

