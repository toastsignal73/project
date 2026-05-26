<?php
include ('dbconnection.php');
include ('session.admin.php'); 
$getname = mysqli_query($connection, "SELECT * FROM admin_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

if (isset($_POST['submit'])) {
  if (empty($_POST['id_number'])) {
    echo '<script>alert("Fill the required rows in the table!")</script>';
  } else {

    $id_number = mysqli_real_escape_string($connection, $_POST['id_number']);
    $lastname = mysqli_real_escape_string($connection, $_POST['lastname']);
    $firstname = mysqli_real_escape_string($connection, $_POST['firstname']);
    $middlename = mysqli_real_escape_string($connection, $_POST['middlename']);
    $suffix = mysqli_real_escape_string($connection, $_POST['suffix']);
    $license_number = mysqli_real_escape_string($connection, $_POST['license_number']);
    $expiration_date = mysqli_real_escape_string($connection, $_POST['expiration_date']);
    $w_lesp = mysqli_real_escape_string($connection, $_POST['w_lesp']);
    $contact_number = mysqli_real_escape_string($connection, $_POST['contact_number']);
    $date_hired = mysqli_real_escape_string($connection, $_POST['date_hired']);
    $date_of_resign = mysqli_real_escape_string($connection, $_POST['date_of_resign']);
    $reasons = mysqli_real_escape_string($connection, $_POST['reasons']);
    $date_of_birth = mysqli_real_escape_string($connection, $_POST['date_of_birth']);
    $sss_number = mysqli_real_escape_string($connection, $_POST['sss_number']);
    $hdmf = mysqli_real_escape_string($connection, $_POST['hdmf']);
    $philhealth = mysqli_real_escape_string($connection, $_POST['philhealth']);
    $tin_number = mysqli_real_escape_string($connection, $_POST['tin_number']);
    $home_address = mysqli_real_escape_string($connection, $_POST['home_address']);
    $previous_company_name = mysqli_real_escape_string($connection, $_POST['previous_company_name']);
    $previous_company_address = mysqli_real_escape_string($connection, $_POST['previous_company_address']);

    $query = mysqli_query($connection, "SELECT * FROM employee_info WHERE id_number = '$id_number'");
    $query1 = mysqli_query($connection, "SELECT * FROM company_staff_info WHERE id_number = '$id_number'");
    $query2 = mysqli_query($connection, "SELECT * FROM admin_info WHERE id_number = '$id_number'");
    $query3 = mysqli_query($connection, "SELECT * FROM emp_accounting_info WHERE id_number = '$id_number'");
    $query4 = mysqli_query($connection, "SELECT * FROM emp_hr_info WHERE id_number = '$id_number'");

    $rows = mysqli_num_rows($query);
    $rows1 = mysqli_num_rows($query1);
    $rows2 = mysqli_num_rows($query2);
    $rows3 = mysqli_num_rows($query3);
    $rows4 = mysqli_num_rows($query4);

    if ($rows == 1) {
      echo '<script>alert("The ID number is already existed in Employee Department!")</script>';
    } elseif ($rows1 == 1) {
        echo '<script>alert("The ID number is already existed in Staff Department!")</script>';
    } elseif ($rows2 == 1) {
        echo '<script>alert("The ID number is already existed in Admin Department!")</script>';
    } elseif ($rows3 == 1) {
        echo '<script>alert("The ID number is already existed in Accounting Department!")</script>';
    } elseif ($rows4 == 1) {
        echo '<script>alert("The ID number is already existed in Employee Department!")</script>';
    } else {

      $insert = "INSERT INTO employee_info (
      id_number, 
      lastname,
      firstname,
      middlename,
      suffix,
      license_number,
      expiration_date,
      w_lesp,
      contact_number,
      date_hired,
      date_of_resign,
      reasons,
      date_of_birth,
      sss_number,
      hdmf,
      philhealth,
      tin_number,
      home_address,
      previous_company_name,
      previous_company_address,
      status
      ) 
      VALUES (
      '$id_number', 
      '$lastname',
      '$firstname',
      '$middlename',
      '$suffix',
      '$license_number',
      '$expiration_date',
      '$w_lesp',
      '$contact_number',
      '$date_hired',
      '$date_of_resign',
      '$reasons',
      '$date_of_birth',
      '$sss_number',
      '$hdmf',
      '$philhealth',
      '$tin_number',
      '$home_address',
      '$previous_company_name',
      '$previous_company_address',
      'active'
      )";

      if (mysqli_query($connection, $insert)) {
        //INSERT THIS EMPLOYEE TO SALARY
        $connection->query($connection, "INSERT INTO employee_salary_info (id_number) VALUES ('$id_number')");
        $connection->query1($connection, "INSERT INTO employee_deduction_info (id_number) VALUES ('$id_number')");
        //recent activity
            $time = date_default_timezone_set("Asia/Manila");
            $timetoday = date("h:i:sa");
            $datetoday = date("m/d/Y");

            $queryrecent = "INSERT INTO recent_activity_info (id_number, act_date, act_time, act_info) 
              VALUES ('$login_session', '$datetoday', '$timetoday', 'Added New Employee into the database')";

            mysqli_query($connection, $queryrecent);
        echo '<script>alert("Successfully added into the database")</script>';
        echo("<script>window.location = 'admin.list.employee.php';</script>");
      } else {
        echo '<script>alert("Error adding into the database")</script>';
        echo("<script>window.location = 'admin.add.employee.php';</script>");
      }
    mysqli_close($connection);
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Add New Employee</title>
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
          Employee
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
    <!-- Button to Open the Modal -->
    <div class="button-wrapper">
    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal">
      Import CSV
    </button>
      </div>

    <!-- The Modal -->
    <div class="modal" id="myModal">
      <div class="modal-dialog">
        <div class="modal-content">

          <!-- Modal Header -->
          <div class="modal-header">
            <h4 class="modal-title">Import CSV file</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>

          <form action="admin.add.edit.employee.csv.php" method="POST" enctype="multipart/form-data">
            <!-- Modal body -->
            <div class="modal-body">
              <div class="custom-file">
                <input type="file" name="file">
              </div>
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
              <input type="submit" class="btn btn-success" name="importSubmit" value="Import CSV">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
          </form>
          
        </div>
      </div>
    </div> 
    <h2>Add New Employee</h2>
    <div class="container">  
      <form method="POST">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody>

            <tr>
              <td>ID Number:
                <div class="form-group w-25">
                  <p><input class="form-control" type="number" name="id_number" min="0" placeholder="123456..." ></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Name:
                <div class="input-group">
                  <div class="form-group w-15">
                    <p><input class="form-control" type="text" name="lastname" placeholder="Last Name..." ></p>
                  </div>
                  <div class="form-group mx-2 w-15">
                    <p><input class="form-control" type="text" name="firstname" placeholder="First Name..." ></p>
                  </div>
                  <div class="form-group w-15">
                    <p><input class="form-control" type="text" name="middlename" placeholder="Middle Name..."></p>
                  </div>
                  <div class="form-group mx-2 w-15">
                    <p><input class="form-control" type="text" name="suffix" placeholder="Extension Name..."></p>
                  </div>
                </div>
              </td>
              </td>
            </tr>
            <tr>
              <td>Position:
                <div class="form-group">
                   <p>     
                  <select class="form-control" name="w_lesp">
                    <option>Select Position...</option>
                    <?php
                      $querypos = "SELECT * FROM position_info ORDER BY position ASC";
                      $resultpos = mysqli_query($connection, $querypos);
                      if (mysqli_num_rows($resultpos) > 0) {
                        while ($row = mysqli_fetch_assoc($resultpos)) {
                          echo '<option value='.$row['pos_id'].'>'.$row['position'].'</option>';
                        }
                      }
                      ?>
                  </select>
                  </p>
                  </div>
              </td>
            </tr>
             

              <td>License Number:
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="license_number" min="0"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Expiration Date:
                <div class="form-group w-25">
                  <p><input class="form-control" type="date" name="expiration_date"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>w/ LESP:
                <div class="form-group">
                   <p>     
                  <select class="form-control" name="w_lesp">
                    <option>Select LESP...</option>
                    <option value="Y">Yes</option>
                    <option value="N">No</option>
                  </select>
                  </p>
                  </div>
              </td>
            </tr>
            <tr>
              <td>Contact Number:
                <div class="form-group w-25">
                  <p><input class="form-control" type="number" name="contact_number" min="0"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Date Hired:
                <div class="form-group w-25">
                  <p><input class="form-control" type="date" name="date_hired"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Date of Resignation:
                <div class="form-group w-25">
                  <p><input class="form-control" type="date" name="date_of_resign"></p>
                </div>
              </td>
            </tr> 
            <tr>
              <td>Reasons:
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="reasons"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Birthdate:
                <div class="form-group w-25">
                  <p><input class="form-control" type="date" name="date_of_birth" ></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>SSS Number:
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="sss_number" min="0"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>HDMF:
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="hdmf" min="0"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>PHIL HEALTH:
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="philhealth" min="0"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>TIN Number:
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="tin_number" min="0"></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Home Address:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="home_address" ></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Previous Company Name:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="previous_company_name" ></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Previous Company Address:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="previous_company_address" ></p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="row">
        <div class="col text-center">
          <button class="btn btn-success btn-lg" name="submit"  type="submit">Add Record</button>
        </div>
      </div>
      </form>       
    </div>
  </main>
  

  <script>
function formToggle(ID){
    var element = document.getElementById(ID);
    if(element.style.display === "none"){
        element.style.display = "block";
    }else{
        element.style.display = "none";
    }
}
</script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>