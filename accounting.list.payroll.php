<?php
include ('dbconnection.php');
include ('session.accounting.php'); 
$getname = mysqli_query($connection, "SELECT * FROM emp_accounting_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <title>Payroll List</title>
    <link rel="stylesheet" type="text/css" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="css/accounting.deductions.css?v=<?php echo time();?>">
   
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
            <a href="accounting.home.php" class="active"><span class="las la-igloo"></span><span>Dashboard</span></a>
          </h3>
          <h3>
            <a href=""><span class="las la-clipboard"></span><span>Reports</span></a>
          </h3>
          <li>
            <a href ="accounting.list.payroll.php"><span style="font-size: 17px;">Payroll</span></a>
          </li><li>
            <a href ="accounting.list.deductions.php"><span style="font-size: 17px;">Deductions</span></a>
          </li>
          
          <h3>
            <a href=""><span class="la la-wrench"></span><span>User Accounts</span></a>
          </h3>
          <li><a href ="accounting.edit.profile.php"><span style="font-size: 17px;">Edit Profile</span></a></li>
          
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
         Payroll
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
            <small>Accounting</small>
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
                          <button style="margin-left: 830px;" ><a href="">Print Payroll<span ></span></a></button>
                          <button><a href="">Print Payslip<span></span></a></button>
                          
                          
                          <br>
                          <br>
                        </p>
                      </div> 
                        
                  </form>
                

                  <form method="POST">
                    <select class="form-control" name="company">
                    <option value="">Select Detachment...</option>
                    <?php
                    $querycompany = "SELECT * FROM company_info ORDER BY company_name ASC";
                    $resultcompany = mysqli_query($connection, $querycompany);
                    if (mysqli_num_rows($resultcompany) > 0) {
                      while ($row = mysqli_fetch_assoc($resultcompany)) {
                        echo '<option value='.$row['company_number'].'>'.$row['company_name'].'</option>';
                      }
                    }
                    ?>
                  </select>
                    <?php   
                      if (isset($_POST['targets'])) {
                        if (empty($_POST['date_end'])) {
                          echo("<script>alert('Please Select a Date!')</script>");
                          echo("<script>window.location = 'accounting.list.payroll.php';</script>");
                          } else { 
                            $datetarget = $_POST['date_end'];
                            $ses_sql = mysqli_query($connection, "SELECT * FROM employee_payroll_info
                                    INNER JOIN employee_info ON employee_payroll_info.id_number = employee_info.id_number
                                    INNER JOIN employee_attendance_info ON employee_info.id_number = employee_attendance_info.id_number
                                    INNER JOIN employee_deduction_info ON employee_payroll_info.deduction_number = employee_deduction_info.deduction_number
                                    INNER JOIN position_info ON employee_info.pos_id = position_info.pos_id
                                    ");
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
                                    echo "<td>Rate Per Day</td>";
                                    echo "<td>Over Time (Total Hours)</td>";
                                    echo "<td>Number of Duty</td>";
                                     echo "<td>Regular Holiday</td>";
                                     echo "<td>Special Holiday</td>";
                                     echo "<td>Night Differential(Number of Days)</td>";
                                    echo "<td>Total Deductions</td>";
                                    echo "<td>Cut Off Salary</td>";
                                    echo "<td>Net Pay</td>";
                                    echo "<td>From</td>";
                                    echo "<td>To</td>";
                                  echo '</tr>';
                                echo '</thead>';
                                echo '<tbody>';
                                  if ($rows != 0) {
                                    while ($row = mysqli_fetch_assoc($ses_sql)) {
                                      echo "<tr>";
                                        echo "<td>" . $row['id_number'] . "</td>";
                                        echo "<td>" . $row['lastname'] . ", " . $row['firstname'] . "</td>";
                                        echo "<td>" . $row['rate_per_hour'] . "</td>";
                                        echo "<td>" . $row['ot_amount'] . "</td>";
                                        echo "<td>" . $row['basic_pay_amount'] . "</td>";
                                        echo "<td>" . $row['regular_holiday_amount'] . "</td>";
                                        echo "<td>" . $row['special_holiday_amount'] . "</td>";
                                        echo "<td>" . $row['night_diffrential_amount'] . "</td>";
                                        echo "<td>" . $row['total_deductions'] . "</td>";
                                        echo "<td>" . $row['gross_pay_amount'] . "</td>";  
                                        echo "<td>" . $row['net_pay_amount'] . "</td>";  
                                        echo "<td>" . $row['date_start'] . "</td>"; 
                                        echo "<td>" . $row['date_end'] . "</td>"; 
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
                                    echo "<td>Rate Per Day</td>";
                                    echo "<td>Over Time (Total Hours)</td>";
                                    echo "<td>Number of Duty</td>";
                                     echo "<td>Regular Holiday</td>";
                                     echo "<td>Special Holiday</td>";
                                     echo "<td>Night Differential(Number of Days)</td>";
                                    echo "<td>Total Deductions</td>";
                                    echo "<td>Cut Off Salary</td>";
                                    echo "<td>Net Pay</td>";
                                    echo "<td>From</td>";
                                    echo "<td>To</td>";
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
                                  $ses_sql = mysqli_query($connection, "SELECT * FROM employee_payroll_info
                                    INNER JOIN employee_info ON employee_payroll_info.id_number = employee_info.id_number
                                    INNER JOIN employee_deduction_info ON employee_payroll_info.deduction_number = employee_deduction_info.deduction_number
                                    INNER JOIN position_info ON employee_info.pos_id = position_info.pos_id
                                    /*INNER JOIN employee_detachment_info ON employee_payroll_info.id_number = employee_detachment_info.id_number
                                    INNER JOIN company_info ON employee_detachment_info.company_number = company_info.company_number*/                             
                                    ");
                                  $rows = mysqli_num_rows($ses_sql);
                                     echo "<td>ID</td>";
                                    echo "<td>Employee name</td>";
                                    echo "<td>Detachment</td>";
                                    echo "<td>Rate Per Day</td>";
                                    echo "<td>Over Time (Total Amount)</td>";
                                    echo "<td>Number of Duty(Total Amount)</td>";
                                     echo "<td>Regular Holiday</td>";
                                     echo "<td>Special Holiday </td>";
                                     echo "<td>Night Differential(Total Amount)</td>";
                                    echo "<td>Total Deductions</td>";
                                    echo "<td>Gross Pay</td>";
                                    echo "<td>Net Pay</td>";
                                     echo "<td>From</td>";
                                     echo "<td>To:</td>";

                                  echo '</tr>';
                                echo '</thead>';
                                echo '<tbody>';
                                  if ($rows != 0) {
                                    while ($row = mysqli_fetch_assoc($ses_sql)) {
                                      echo "<tr>";
                                        echo "<td>" . $row['id_number'] . "</td>";
                                        echo "<td>" . $row['lastname'] . ", " . $row['firstname'] . "</td>";
                                        echo "<td>" . $row['rate_per_hour'] . "</td>";
                                        echo "<td>" . $row['rate_per_hour'] . "</td>";
                                        echo "<td>" . $row['ot_amount'] . "</td>";
                                        echo "<td>" . $row['basic_pay_amount'] . "</td>";
                                        echo "<td>" . $row['regular_holiday_amount'] . "</td>";
                                        echo "<td>" . $row['special_holiday_amount'] . "</td>";
                                        echo "<td>" . $row['night_diffrential_amount'] . "</td>";
                                        echo "<td>" . $row['total_deductions'] . "</td>";
                                        echo "<td>" . $row['gross_pay_amount'] . "</td>";  
                                        echo "<td>" . $row['net_pay_amount'] . "</td>";  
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

