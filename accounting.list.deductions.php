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
    <title>Deduction List</title>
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
         Deductions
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
                  <input type="text" class="form-control" id="myInput" onkeyup="myFunction()" placeholder="Search Name..">
        
                          <br>
                          <br>
                        </p>
                      </div>  
                  </form>
                  <table id="myTable" class="table table-hover table-bordered">
                            <thead>
                              <tr>
                              <?php 
                              $ses_sql = mysqli_query($connection, "SELECT * FROM employee_deduction_info
                                INNER JOIN employee_info ON employee_deduction_info.id_number = employee_info.id_number
                              
                                ");
                              $rows = mysqli_num_rows($ses_sql);
                                echo "<td>ID</td>";
                                echo "<td>Employee name</td>";
                                echo "<td>SSS</td>";
                                echo "<td>HDMF</td>";
                                echo "<td>PhilC</td>";
                                echo "<td>SSS LOAN</td>";
                                echo "<td>HDMF LOAN</td>";
                                echo "<td>Cash Advance</td>";
                                echo "<td>Comapny Loan</td>";
                                echo "<td>Fire Arms</td>";
                                echo "<td>Total</td>";
                                //echo "<td>FROM:</td>";
                                //echo "<td>TO:</td>";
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
                                    echo "<td>" . $row['lastname'] . ", " . $row['firstname'] ."</td>";
                                    echo "<td>" . $row['sss_amount'] . "</td>";
                                    echo "<td>" . $row['hdmf_amount'] . "</td>";
                                    echo "<td>" . $row['phil_health_amount'] . "</td>";
                                    echo "<td>" . $row['sss_loan_amount'] . "</td>";
                                    echo "<td>" . $row['hdmf_loan_amount'] . "</td>";
                                    echo "<td>" . $row['cash_advances_amount'] . "</td>";
                                    echo "<td>" . $row['company_loan_amount'] . "</td>";
                                    echo "<td>" . $row['firearms_defective_amount'] . "</td>";
                                    echo "<td>" . $row['total_deductions'] . "</td>";
                                    echo '<td>'; 
                                      echo '<button><a class="btn btn-success btn-sm mr-3 w-25" href="accounting.add.deductions.php?id='. $row['deduction_number'] .'" role="button">Edit</button></a>';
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

